@extends('layouts.theme')

@section('title', 'Complete Payment – '.$order->booking_code)

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[80vh]">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl border border-primary-green/10 p-7 sm:p-10 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green text-xs font-extrabold uppercase tracking-wider mb-4">
                    Step 2 of 2 &bull; Midtrans Payment
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-green">Ready to Pay</h1>
                <p class="mt-2 text-sm text-gray-600">
                    Booking Code: <strong class="text-primary-green">{{ $order->booking_code }}</strong>
                </p>

                <div class="mt-6 rounded-2xl bg-cream-bg p-5 text-left space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Visitor Name</span>
                        <span class="font-bold text-dark-text">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Visit Date</span>
                        <span class="font-bold text-dark-text">{{ $order->visit_date?->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-primary-green/10">
                        <span class="font-bold text-primary-green">Total Payable</span>
                        <span class="text-lg font-extrabold text-primary-green">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <button id="pay-button" type="button"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary-green hover:bg-accent-turquoise text-white font-bold px-8 py-4 rounded-full shadow-lg transition">
                        <span>Pay Now with Midtrans</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>

                    <a href="{{ route('orders.show', $order) }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-4 rounded-full bg-cream-bg hover:bg-secondary-yellow/40 text-primary-green font-bold text-sm transition">
                        Check Order Status
                    </a>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Powered by Midtrans Snap ({{ config('midtrans.is_production') ? 'Production' : 'Sandbox' }} Mode)
                </p>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        function openMidtransSnap() {
            if (typeof window.snap === 'undefined') {
                return;
            }
            window.snap.pay(@js($snapToken), {
                onSuccess: function () {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Pembelian Tiket Berhasil!',
                            text: 'Pembayaran berhasil. Mengarahkan ke E-Ticket Anda...',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                            confirmButtonColor: '#07551C',
                        }).then(() => {
                            window.location.href = @js(route('orders.show', $order));
                        });
                    } else {
                        window.location.href = @js(route('orders.show', $order));
                    }
                },
                onPending: function () {
                    window.location.href = @js(route('orders.show', $order));
                },
                onError: function () {
                    alert('Payment failed or expired. You can retry from your order details page.');
                },
                onClose: function () {
                    // User closed popup; keep Pay Now button available.
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('pay-button')?.addEventListener('click', openMidtransSnap);
            openMidtransSnap();
        });
    </script>
@endsection
