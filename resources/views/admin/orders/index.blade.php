@extends('layouts.admin')

@section('title', 'Orders – The Nice Park Admin')
@section('page_title', 'Orders & Midtrans Payments')

@section('content')
    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-primary-green">All Orders</h3>
            <a href="{{ route('admin.finance.index') }}" class="px-4 py-2 rounded-full bg-secondary-yellow text-primary-green text-xs font-bold hover:bg-accent-turquoise hover:text-white transition">
                Financial Charts &amp; Report
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Booking Code</th>
                        <th class="px-6 py-3.5">Customer</th>
                        <th class="px-6 py-3.5">Visit Date</th>
                        <th class="px-6 py-3.5">Amount</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-cream-bg/40 transition">
                            <td class="px-6 py-4 font-bold text-primary-green">{{ $order->booking_code }}</td>
                            <td class="px-6 py-4">{{ $order->customer_name ?? $order->user?->name ?? 'Guest' }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $order->visit_date?->format('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'paid' ? 'bg-green-100 text-primary-green' : ($order->status === 'pending' ? 'bg-secondary-yellow/40 text-primary-green' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-primary-green font-semibold hover:underline">Detail</a>
                                <a href="{{ route('admin.orders.edit', $order) }}" class="text-accent-turquoise font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Delete this order?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">{{ $orders->links() }}</div>
    </div>
@endsection
