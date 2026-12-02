@extends('layouts.theme')

@section('title', 'Order '.$order->booking_code.' – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[80vh]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary-green hover:text-accent-turquoise mb-6 transition">
                <span>&larr; Back to My Orders</span>
            </a>

            @if (session('status'))
                <div class="mb-6 rounded-2xl bg-white border border-primary-green/20 shadow-sm p-4 text-sm font-semibold text-primary-green">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-xl border border-primary-green/10 p-7 sm:p-10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Booking Code</span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-green">{{ $order->booking_code }}</h1>
                    </div>
                    <span class="self-start sm:self-auto px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $order->status === 'paid' ? 'bg-green-100 text-primary-green' : ($order->status === 'pending' ? 'bg-secondary-yellow text-primary-green' : 'bg-red-100 text-red-700') }}">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-6 border-b border-gray-100 text-sm">
                    <div>
                        <span class="text-gray-500 block">Visitor Name</span>
                        <strong class="text-dark-text">{{ $order->customer_name ?? $order->user?->name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Visit Date</span>
                        <strong class="text-dark-text">{{ $order->visit_date?->format('d M Y') ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Items</span>
                        <strong class="text-dark-text">
                            @foreach ($order->items as $item)
                                {{ $item->ticket?->name ?? $item->schoolPackage?->name ?? 'Park Pass' }} (&times;{{ $item->quantity }})@if (! $loop->last), @endif
                            @endforeach
                        </strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Total Amount</span>
                        <strong class="text-lg text-primary-green">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>

                @if ($order->status === 'paid' && $order->eTicket)
                    <div class="pt-8 text-center">
                        <span class="inline-block px-4 py-1 rounded-full bg-cream-bg text-primary-green text-xs font-bold uppercase tracking-wider mb-3">
                            Ready for Park Entry
                        </span>
                        <h2 class="text-xl font-extrabold text-primary-green mb-4">Your Digital E-Ticket</h2>
                        <div class="inline-block p-6 rounded-3xl bg-cream-bg border border-primary-green/15 shadow-inner">
                            <img src="{{ asset('storage/'.$order->eTicket->qr_code_path) }}" alt="E-Ticket QR Code" class="w-52 h-52 mx-auto" />
                            <p class="mt-3 font-mono font-bold text-primary-green">{{ $order->eTicket->booking_code }}</p>
                            <p class="text-xs text-gray-500 mt-1">Show this QR code at The Nice Park entrance gate.</p>
                        </div>
                    </div>
                @elseif ($order->status === 'pending')
                    <div class="pt-8 text-center space-y-4">
                        <p class="text-sm text-gray-600">
                            Your booking is waiting for payment confirmation via Midtrans.
                        </p>
                        <div class="flex flex-wrap items-center justify-center gap-3">
                            @if ($order->payment?->snap_token)
                                <button id="resume-pay-btn" type="button"
                                        class="px-7 py-3.5 rounded-full bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold text-sm shadow-md transition">
                                    Pay Now with Midtrans
                                </button>
                            @endif

                            <form method="POST" action="{{ route('orders.sync', $order) }}">
                                @csrf
                                <button type="submit" class="px-6 py-3.5 rounded-full bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm shadow-md transition">
                                    Verify Payment Status
                                </button>
                            </form>
                        </div>
                    </div>

                    @if ($order->payment?->snap_token)
                        <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
                        <script>
                            document.getElementById('resume-pay-btn')?.addEventListener('click', function () {
                                if (typeof window.snap !== 'undefined') {
                                    window.snap.pay(@js($order->payment->snap_token), {
                                        onSuccess: () => window.location.reload(),
                                        onPending: () => window.location.reload(),
                                        onError: () => alert('Payment failed. Please try again.'),
                                    });
                                }
                            });
                        </script>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection
