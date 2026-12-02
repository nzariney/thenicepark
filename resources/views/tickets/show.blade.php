@extends('layouts.theme')

@section('title', $ticket->name.' – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary-green hover:text-accent-turquoise mb-6 transition">
                <span>&larr; Back to All Tickets</span>
            </a>

            <div class="bg-white rounded-3xl shadow-xl border border-primary-green/10 overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-5 bg-cream-bg">
                    <img src="{{ $ticket->photo_path ? asset('storage/'.$ticket->photo_path) : asset('images/playground.jpg') }}"
                         alt="{{ $ticket->name }}"
                         class="w-full h-72 md:h-full object-cover" />
                </div>

                <div class="md:col-span-7 p-7 sm:p-9 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3.5 py-1 rounded-full bg-accent-turquoise/15 text-primary-green text-xs font-bold uppercase tracking-wider mb-3">
                            Park Entry Pass
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-green">{{ $ticket->name }}</h1>
                        <p class="mt-3 text-gray-600 leading-relaxed">{{ $ticket->description }}</p>

                        <div class="mt-6 p-4 rounded-2xl bg-cream-bg flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold text-gray-500">Ticket Price</div>
                                <div class="flex items-baseline gap-2 mt-0.5">
                                    @if ($ticket->price_promo)
                                        <span class="text-2xl font-extrabold text-primary-green">Rp{{ number_format((float) $ticket->price_promo, 0, ',', '.') }}</span>
                                        <span class="text-sm line-through text-gray-400">Rp{{ number_format((float) $ticket->price_normal, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-2xl font-extrabold text-primary-green">Rp{{ number_format((float) $ticket->price_normal, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-white text-primary-green text-xs font-bold shadow-sm">
                                Daily Quota: {{ $ticket->quota }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-8">
                        @auth
                            <a href="{{ route('checkout.create', $ticket) }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-primary-green hover:bg-accent-turquoise text-white font-bold py-3.5 px-6 rounded-full shadow-md transition">
                                <span>Proceed to Checkout</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold py-3.5 px-6 rounded-full shadow-md transition">
                                <span>Log In to Book This Ticket</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
