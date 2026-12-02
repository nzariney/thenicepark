<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Show the checkout page for a given ticket.
     */
    public function create(Ticket $ticket): View
    {
        abort_unless($ticket->is_active, 404);

        return view('checkout.create', compact('ticket'));
    }

    /**
     * Process the checkout form and create a Midtrans Snap transaction.
     */
    public function store(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'exists:tickets,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $ticket = Ticket::findOrFail($data['ticket_id']);
        abort_unless($ticket->is_active, 404);

        $unitPrice = (float) ($ticket->price_promo ?? $ticket->price_normal);
        $subtotal = $unitPrice * (int) $data['quantity'];
        $discount = 0.0;
        $voucher = null;

        if (! empty($data['voucher_code'])) {
            $voucher = Voucher::where('code', strtoupper(trim($data['voucher_code'])))
                ->where('is_active', true)
                ->first();

            if ($voucher) {
                $discount = $voucher->calculateDiscount($subtotal);
            }
        }

        $total = max(0.0, $subtotal - $discount);
        $bookingCode = 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(6));

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'booking_code' => $bookingCode,
                'customer_name' => $data['name'],
                'customer_email' => $data['email'],
                'customer_phone' => $data['phone'],
                'visit_date' => $data['visit_date'],
                'total_amount' => $total,
                'status' => $total <= 0 ? 'paid' : 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'ticket_id' => $ticket->id,
                'quantity' => (int) $data['quantity'],
                'price' => $unitPrice,
            ]);

            $payment = Payment::create([
                'order_id' => $order->id,
                'midtrans_transaction_id' => 'PENDING-'.$bookingCode,
                'status' => $total <= 0 ? 'settlement' : 'pending',
                'amount' => $total,
                'paid_at' => $total <= 0 ? now() : null,
            ]);

            if ($voucher && $discount > 0) {
                VoucherUsage::create([
                    'voucher_id' => $voucher->id,
                    'order_id' => $order->id,
                    'used_at' => now(),
                ]);
            }

            if ($total <= 0) {
                $this->midtrans->ensureETicket($order, 'paid');
                DB::commit();

                return redirect()->route('orders.show', $order)
                    ->with('sweet_alert', [
                        'title' => 'Pembelian Tiket Berhasil!',
                        'text' => 'E-Ticket Anda sudah siap digunakan.',
                        'icon' => 'success',
                        'timer' => 4000,
                    ]);
            }

            $snapData = $this->midtrans->createSnapTransaction(
                order: $order,
                itemName: $ticket->name,
                quantity: (int) $data['quantity'],
                unitPrice: (int) round($unitPrice),
                discount: (int) round($discount),
                itemId: 'TKT-'.$ticket->id,
            );

            $payment->update([
                'snap_token' => $snapData['snap_token'],
                'response' => $snapData,
            ]);

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['payment' => 'Could not initialize Midtrans payment: '.$e->getMessage()]);
        }

        return view('checkout.snap', [
            'snapToken' => $snapData['snap_token'],
            'redirectUrl' => $snapData['redirect_url'],
            'snapJsUrl' => $this->midtrans->snapJsUrl(),
            'clientKey' => config('midtrans.client_key'),
            'order' => $order->load('items.ticket', 'items.schoolPackage'),
        ]);
    }
}
