@extends('layouts.theme')

@section('title', 'Payment Confirmed – The Nice Park')

@section('content')
    <section class="py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white rounded-3xl shadow-xl border border-primary-green/10 p-8 sm:p-10">
                <div class="w-16 h-16 rounded-full bg-cream-bg text-primary-green mx-auto flex items-center justify-center mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold text-primary-green">Thank You!</h1>
                <p class="mt-2 text-gray-600">Your transaction has been submitted. Access your latest E-Ticket below.</p>

                @php $eTicket = Auth::user()?->eTickets()->latest()->first(); @endphp
                @if ($eTicket)
                    <div class="mt-6 bg-cream-bg rounded-2xl p-6 inline-block border border-primary-green/10">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Latest E-Ticket</p>
                        <p class="text-xl font-extrabold text-primary-green mb-4">{{ $eTicket->booking_code }}</p>
                        <img src="{{ asset('storage/'.$eTicket->qr_code_path) }}" alt="QR Code" class="mx-auto w-48 h-48" />
                    </div>
                @endif

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('orders.index') }}" class="px-6 py-3 rounded-full bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm transition">
                        View All My Orders
                    </a>
                    <a href="{{ route('home') }}" class="px-6 py-3 rounded-full bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold text-sm transition">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
