@extends('layouts.theme')

@section('title', 'Checkout – '.$ticket->name)

@section('content')
    @php
        $unitPrice = (int) round((float) ($ticket->price_promo ?? $ticket->price_normal));
    @endphp

    <section class="py-12 sm:py-16 bg-cream-bg min-h-[80vh]"
             x-data="{
                qty: {{ (int) old('quantity', 1) }},
                unitPrice: {{ $unitPrice }},
                formatRp(n) {
                    return 'Rp' + new Intl.NumberFormat('id-ID').format(Math.max(0, n));
                }
             }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('tickets.show', $ticket) }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary-green hover:text-accent-turquoise mb-6 transition">
                <span>&larr; Back to Ticket Details</span>
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Checkout Form --}}
                <div class="lg:col-span-7 bg-white rounded-3xl shadow-xl border border-primary-green/10 p-7 sm:p-9">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-bold uppercase tracking-wider mb-3">
                        Step 1 of 2 &bull; Visitor Details
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-green mb-6">Complete Your Booking</h1>

                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
                        @csrf
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="name" value="Visitor Name" />
                                <x-text-input id="name" name="name" type="text" :value="old('name', auth()->user()?->name)" required />
                            </div>
                            <div>
                                <x-input-label for="email" value="Email Address" />
                                <x-text-input id="email" name="email" type="email" :value="old('email', auth()->user()?->email)" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="phone" value="Phone / WhatsApp" />
                                <x-text-input id="phone" name="phone" type="text" :value="old('phone')" placeholder="081234567890" required />
                            </div>
                            <div>
                                <x-input-label for="visit_date" value="Visit Date" />
                                <x-text-input id="visit_date" name="visit_date" type="date" :value="old('visit_date', now()->addDay()->toDateString())" min="{{ now()->toDateString() }}" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="quantity" value="Ticket Quantity" />
                                <input id="quantity" name="quantity" type="number" min="1" max="50" x-model.number="qty" required
                                       class="w-full rounded-xl border-gray-200 bg-white text-dark-text shadow-sm focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3" />
                            </div>
                            <div>
                                <x-input-label for="voucher_code" value="Promo Voucher Code (Optional)" />
                                <x-text-input id="voucher_code" name="voucher_code" type="text" :value="old('voucher_code')" placeholder="e.g. NICEPARK10" />
                            </div>
                        </div>

                        <div class="pt-4">
                            <x-primary-button class="w-full py-4 text-base">
                                <span>Proceed to Midtrans Payment</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </x-primary-button>
                        </div>
                    </form>
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-5 bg-white rounded-3xl shadow-lg border border-primary-green/10 p-7">
                    <h2 class="text-lg font-extrabold text-primary-green mb-4">Order Summary</h2>

                    <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
                        <img src="{{ $ticket->photo_path ? asset('storage/'.$ticket->photo_path) : asset('images/playground.jpg') }}"
                             alt="{{ $ticket->name }}"
                             class="w-20 h-16 rounded-2xl object-cover shrink-0" />
                        <div>
                            <h3 class="font-bold text-dark-text">{{ $ticket->name }}</h3>
                            <p class="text-sm text-primary-green font-bold" x-text="formatRp(unitPrice) + ' / visitor'"></p>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <dt>Quantity</dt>
                            <dd class="font-semibold text-dark-text"><span x-text="qty"></span> ticket(s)</dd>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <dt>Estimated Total</dt>
                            <dd class="text-lg font-extrabold text-primary-green" x-text="formatRp(qty * unitPrice)"></dd>
                        </div>
                    </dl>

                    <div class="mt-6 rounded-2xl bg-cream-bg p-4 text-xs text-gray-600 leading-relaxed">
                        Payments are processed securely via <strong class="text-primary-green">Midtrans Snap</strong> (QRIS, Virtual Account, E-Wallet, and Cards). Discount vouchers are applied automatically on the next step.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
