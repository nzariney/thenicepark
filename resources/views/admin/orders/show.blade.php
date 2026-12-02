@extends('layouts.admin')

@section('title', 'Order '.$order->booking_code)
@section('page_title', 'Order Detail – '.$order->booking_code)

@section('content')
    <div class="max-w-3xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7 space-y-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <div>
                <h3 class="text-xl font-extrabold text-primary-green">{{ $order->booking_code }}</h3>
                <p class="text-xs text-gray-500">Created {{ $order->created_at?->format('d M Y H:i') }}</p>
            </div>
            <span class="px-4 py-1 rounded-full text-xs font-extrabold uppercase bg-cream-bg text-primary-green">
                {{ $order->status }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Customer Name</dt><dd class="font-bold">{{ $order->customer_name ?? $order->user?->name ?? 'Guest' }}</dd></div>
            <div><dt class="text-gray-500">Email</dt><dd class="font-bold">{{ $order->customer_email ?? $order->user?->email ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Phone</dt><dd class="font-bold">{{ $order->customer_phone ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Visit Date</dt><dd class="font-bold">{{ $order->visit_date?->format('d M Y') ?? '-' }}</dd></div>
            <div><dt class="text-gray-500">Total Amount</dt><dd class="font-extrabold text-primary-green text-lg">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd></div>
            <div><dt class="text-gray-500">Midtrans ID / Channel</dt><dd class="font-mono text-xs">{{ $order->payment?->midtrans_transaction_id ?? '-' }} ({{ $order->payment?->payment_type ?? 'snap' }})</dd></div>
        </dl>

        <div class="pt-4 border-t border-gray-100 flex items-center gap-3">
            <a href="{{ route('admin.orders.edit', $order) }}" class="px-5 py-2.5 rounded-full bg-primary-green text-white text-sm font-bold hover:bg-accent-turquoise transition">Update Status</a>
            <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Back to List</a>
        </div>
    </div>
@endsection
