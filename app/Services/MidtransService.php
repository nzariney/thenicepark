<?php

namespace App\Services;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\Payment;
use App\Notifications\OrderSettled;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Throwable;

class MidtransService
{
    /**
     * Configure global Midtrans SDK credentials from config/midtrans.php.
     */
    public function configure(): void
    {
        $serverKey = trim((string) config('midtrans.server_key'));
        $clientKey = trim((string) config('midtrans.client_key'));

        if (
            $serverKey === ''
            || $clientKey === ''
            || str_contains(strtolower($serverKey), 'your_')
            || str_contains(strtolower($clientKey), 'your_')
        ) {
            throw new RuntimeException(
                'Midtrans API keys in .env are still missing or placeholder values (e.g. your_sandbox_server_key). Please replace MIDTRANS_SERVER_KEY and MIDTRANS_CLIENT_KEY in .env with your real keys from Midtrans Dashboard -> Settings -> Access Keys.'
            );
        }

        Config::$serverKey = $serverKey;
        Config::$clientKey = $clientKey;
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    /**
     * Return the Snap.js script URL matching the configured environment.
     */
    public function snapJsUrl(): string
    {
        return config('midtrans.is_production', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Create a real Midtrans Snap transaction for an order.
     *
     * @return array{snap_token: string, redirect_url: string, order_id: string}
     */
    public function createSnapTransaction(
        Order $order,
        string $itemName,
        int $quantity,
        int $unitPrice,
        int $discount = 0,
        string $itemId = 'ITEM-1'
    ): array {
        $this->configure();

        $grossAmount = max(1, (int) round((float) $order->total_amount));
        $itemDetails = [
            [
                'id' => $itemId,
                'price' => $unitPrice,
                'quantity' => $quantity,
                'name' => mb_substr($itemName, 0, 50),
            ],
        ];

        if ($discount > 0) {
            $itemDetails[] = [
                'id' => 'VOUCHER-DISCOUNT',
                'price' => -$discount,
                'quantity' => 1,
                'name' => 'Voucher Discount',
            ];
        }

        // Guarantee gross_amount exactly matches sum of item_details
        $itemsSum = collect($itemDetails)->sum(fn (array $item) => $item['price'] * $item['quantity']);
        if ($itemsSum !== $grossAmount) {
            $itemDetails = [
                [
                    'id' => $itemId,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => mb_substr($itemName, 0, 50),
                ],
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->booking_code,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->customer_name ?? $order->user?->name ?? 'Guest',
                'email' => $order->customer_email ?? $order->user?->email ?? 'guest@thenicepark.id',
                'phone' => $order->customer_phone ?? '081200000000',
            ],
            'callbacks' => [
                'finish' => route('orders.show', $order),
            ],
        ];

        $response = Snap::createTransaction($params);

        return [
            'snap_token' => (string) $response->token,
            'redirect_url' => (string) ($response->redirect_url ?? ''),
            'order_id' => $order->booking_code,
        ];
    }

    /**
     * Verify Midtrans webhook SHA-512 signature.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifySignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('midtrans.server_key');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '' || $serverKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Fetch live transaction status from Midtrans API and synchronize the local order.
     */
    public function syncOrderStatus(Order $order): string
    {
        $this->configure();

        $statusResponse = Transaction::status($order->booking_code);
        $payload = json_decode(json_encode($statusResponse, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);

        return $this->applyTransactionPayload($order, $payload);
    }

    /**
     * Apply a Midtrans transaction payload (from webhook or status API) to the order and payment.
     *
     * @param  array<string, mixed>  $payload
     */
    public function applyTransactionPayload(Order $order, array $payload): string
    {
        $transactionStatus = (string) ($payload['transaction_status'] ?? 'pending');
        $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
        $transactionId = (string) ($payload['transaction_id'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? '');

        $isPaid = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

        $paymentStatus = match (true) {
            $isPaid => 'settlement',
            $transactionStatus === 'expire' => 'expire',
            in_array($transactionStatus, ['cancel', 'deny'], true) => 'cancel',
            $transactionStatus === 'failure' => 'failure',
            default => 'pending',
        };

        $orderStatus = match (true) {
            $isPaid => 'paid',
            in_array($transactionStatus, ['refund', 'partial_refund'], true) => 'refunded',
            in_array($transactionStatus, ['expire', 'cancel', 'deny', 'failure'], true) => 'cancelled',
            default => 'pending',
        };

        DB::transaction(function () use ($order, $payload, $transactionId, $paymentType, $paymentStatus, $orderStatus, $isPaid): void {
            $order->update(['status' => $orderStatus]);

            /** @var Payment|null $payment */
            $payment = $order->payment;
            if ($payment) {
                $paymentUpdate = [
                    'status' => $paymentStatus,
                    'payment_type' => $paymentType !== '' ? $paymentType : $payment->payment_type,
                    'response' => array_merge($payment->response ?? [], ['midtrans' => $payload]),
                ];

                if ($transactionId !== '') {
                    $paymentUpdate['midtrans_transaction_id'] = $transactionId;
                }

                if ($isPaid && ! $payment->paid_at) {
                    $paymentUpdate['paid_at'] = now();
                }

                $payment->update($paymentUpdate);
            }

            if ($isPaid) {
                $this->ensureETicket($order, 'paid');
            }
        });

        if ($isPaid && $order->user) {
            try {
                $order->user->notify(new OrderSettled($order->fresh()));
            } catch (Throwable $e) {
                Log::warning('Failed to send OrderSettled notification', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $orderStatus;
    }

    /**
     * Ensure an E-Ticket record and QR SVG exist for the given order.
     */
    public function ensureETicket(Order $order, string $paymentStatus = 'paid'): ETicket
    {
        $order->loadMissing('items', 'eTicket', 'user');

        if ($order->eTicket) {
            if ($order->eTicket->payment_status !== $paymentStatus) {
                $order->eTicket->update(['payment_status' => $paymentStatus]);
            }

            return $order->eTicket;
        }

        $qrPath = 'etickets/'.$order->booking_code.'.svg';
        $qrSvg = QrCode::format('svg')->size(260)->margin(1)->generate($order->booking_code);
        Storage::disk('public')->put($qrPath, $qrSvg);

        $firstItem = $order->items->first();
        $ticketType = $firstItem?->school_package_id ? 'school' : 'general';
        $totalQty = max(1, (int) $order->items->sum('quantity'));

        return ETicket::create([
            'order_id' => $order->id,
            'booking_code' => $order->booking_code,
            'qr_code_path' => $qrPath,
            'customer_name' => $order->customer_name ?? $order->user?->name ?? 'Visitor',
            'visit_date' => $order->visit_date?->toDateString() ?? now()->addDay()->toDateString(),
            'quantity' => $totalQty,
            'ticket_type' => $ticketType,
            'payment_status' => $paymentStatus,
            'usage_status' => 'unused',
        ]);
    }
}
