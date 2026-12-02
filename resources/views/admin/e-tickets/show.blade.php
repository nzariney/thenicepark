@extends('layouts.admin')

@section('title', 'E-Ticket '.$eTicket->booking_code)
@section('page_title', 'E-Ticket Detail')

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7 text-center space-y-5">
        <h3 class="text-2xl font-extrabold text-primary-green">{{ $eTicket->booking_code }}</h3>
        <p class="text-sm text-gray-600">{{ $eTicket->customer_name }} &bull; {{ $eTicket->quantity }} guest(s) &bull; {{ $eTicket->visit_date?->format('d M Y') }}</p>
        <div class="inline-block p-5 rounded-3xl bg-cream-bg border border-primary-green/10">
            <img src="{{ asset('storage/'.$eTicket->qr_code_path) }}" alt="QR Code" class="w-48 h-48 mx-auto" />
        </div>
        <div class="flex justify-center gap-3 pt-2">
            @if ($eTicket->usage_status === 'unused')
                <form method="POST" action="{{ route('admin.e-tickets.check-in', $eTicket) }}">
                    @csrf
                    <x-primary-button>Mark as Checked In</x-primary-button>
                </form>
            @endif
            <a href="{{ route('admin.e-tickets.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Back</a>
        </div>
    </div>
@endsection
