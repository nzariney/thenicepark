<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Handle Midtrans HTTP notification callbacks with SHA-512 signature verification.
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('Midtrans webhook received', [
            'order_id' => $payload['order_id'] ?? null,
            'transaction_status' => $payload['transaction_status'] ?? null,
        ]);

        if (empty($payload['order_id']) || empty($payload['transaction_status'])) {
            return response()->json(['message' => 'Invalid Midtrans payload'], 400);
        }

        if (! $this->midtrans->verifySignature($payload)) {
            Log::warning('Midtrans webhook rejected due to invalid signature', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('booking_code', $payload['order_id'])->first();
        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $status = $this->midtrans->applyTransactionPayload($order, $payload);

        return response()->json([
            'message' => 'ok',
            'order_status' => $status,
        ]);
    }
}
