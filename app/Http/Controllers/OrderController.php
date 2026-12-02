<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Display the authenticated visitor's orders.
     */
    public function index(): View
    {
        $orders = Order::with(['items.ticket', 'items.schoolPackage', 'payment', 'eTicket'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show order details, Midtrans payment button (if pending), or E-Ticket QR code (if paid).
     */
    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()?->is_admin, 403);

        $order->load(['items.ticket', 'items.schoolPackage', 'payment', 'eTicket']);

        if ($order->status === 'pending' && $order->payment?->snap_token) {
            try {
                $this->midtrans->syncOrderStatus($order);
                $order->refresh()->load(['items.ticket', 'items.schoolPackage', 'payment', 'eTicket']);
            } catch (Throwable) {
                // Transaction may not yet have a payment attempt on Midtrans side; keep pending silently.
            }
        }

        return view('orders.show', [
            'order' => $order,
            'snapJsUrl' => $this->midtrans->snapJsUrl(),
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

    /**
     * Explicitly query Midtrans Transaction Status API for this order.
     */
    public function syncStatus(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()?->is_admin, 403);

        try {
            $status = $this->midtrans->syncOrderStatus($order);

            return redirect()->route('orders.show', $order)
                ->with('sweet_alert', [
                    'title' => $status === 'paid' ? 'Pembelian Tiket Berhasil!' : 'Status Pembayaran Diperbarui',
                    'text' => $status === 'paid'
                        ? 'Pembayaran diterima dan E-Ticket Anda sudah aktif.'
                        : 'Status pembayaran saat ini: '.ucfirst($status).'.',
                    'icon' => $status === 'paid' ? 'success' : 'info',
                    'timer' => 4000,
                ]);
        } catch (Throwable $e) {
            return redirect()->route('orders.show', $order)
                ->withErrors(['payment' => 'Midtrans status check failed: '.$e->getMessage()]);
        }
    }
}
