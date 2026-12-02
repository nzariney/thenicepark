<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\SchoolPackage;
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

class SchoolPackageController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * List all active school packages.
     */
    public function index(): View
    {
        $packages = SchoolPackage::where('is_active', true)->paginate(9);

        return view('school-packages.index', compact('packages'));
    }

    /**
     * Show a single package detail and booking form.
     */
    public function show(SchoolPackage $package): View
    {
        abort_unless($package->is_active, 404);

        return view('school-packages.show', compact('package'));
    }

    /**
     * Apply for a school package and start real Midtrans Snap checkout.
     */
    public function apply(Request $request, SchoolPackage $package): View|RedirectResponse
    {
        abort_unless($package->is_active, 404);

        $data = $request->validate([
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'participants' => ['required', 'integer', 'min:'.$package->min_participants],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $unitPrice = (float) $package->price_per_participant;
        $subtotal = $unitPrice * (int) $data['participants'];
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
        $bookingCode = 'SCH-'.now()->format('ymd').'-'.Str::upper(Str::random(6));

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
                'school_package_id' => $package->id,
                'quantity' => (int) $data['participants'],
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
                        'title' => 'Pemesanan Paket Berhasil!',
                        'text' => 'Booking kunjungan sekolah Anda telah dikonfirmasi.',
                        'icon' => 'success',
                        'timer' => 4000,
                    ]);
            }

            $snapData = $this->midtrans->createSnapTransaction(
                order: $order,
                itemName: $package->name,
                quantity: (int) $data['participants'],
                unitPrice: (int) round($unitPrice),
                discount: (int) round($discount),
                itemId: 'PKG-'.$package->id,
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
