@extends('layouts.theme')

@section('title', 'My Orders – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-bold uppercase tracking-wider mb-2">
                        My Bookings
                    </span>
                    <h1 class="text-3xl font-extrabold text-primary-green">Orders &amp; E-Tickets</h1>
                </div>
                <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-2 bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm px-6 py-3 rounded-full shadow-md transition">
                    <span>Book Another Visit</span>
                </a>
            </div>

            <div class="space-y-4">
                @forelse ($orders as $order)
                    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="text-lg font-extrabold text-primary-green">{{ $order->booking_code }}</span>
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'paid' ? 'bg-green-100 text-primary-green' : ($order->status === 'pending' ? 'bg-secondary-yellow/40 text-primary-green' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1.5">
                                @foreach ($order->items as $item)
                                    {{ $item->ticket?->name ?? $item->schoolPackage?->name ?? 'Park Pass' }} (&times;{{ $item->quantity }})@if (! $loop->last), @endif
                                @endforeach
                                &bull; Visit Date: <strong>{{ $order->visit_date?->format('d M Y') ?? '-' }}</strong>
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <div class="text-xs text-gray-400">Total</div>
                                <div class="text-lg font-extrabold text-primary-green">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</div>
                            </div>
                            <a href="{{ route('orders.show', $order) }}" class="px-5 py-2.5 rounded-full bg-primary-green hover:bg-accent-turquoise text-white text-sm font-bold transition">
                                {{ $order->status === 'pending' ? 'Pay / Check' : 'View E-Ticket' }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl p-12 text-center shadow-sm text-gray-500">
                        You don't have any bookings yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
