@extends('layouts.admin')

@section('title', 'Data Pembayaran – The Nice Park Admin')
@section('page_title', 'Data Pembayaran Midtrans')

@section('content')
    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h3 class="text-lg font-extrabold text-primary-green">Riwayat Transaksi Midtrans</h3>
            <form method="GET" action="{{ route('admin.payments.index') }}" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-2">
                    <option value="">Semua Status</option>
                    @foreach (['pending', 'settlement', 'expire', 'cancel', 'failure'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Booking Code</th>
                        <th class="px-6 py-3.5">Midtrans Tx ID</th>
                        <th class="px-6 py-3.5">Channel</th>
                        <th class="px-6 py-3.5">Amount</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Paid At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-cream-bg/40 transition">
                            <td class="px-6 py-4 font-bold text-primary-green">
                                @if ($payment->order)
                                    <a href="{{ route('admin.orders.show', $payment->order) }}" class="hover:underline">{{ $payment->order->booking_code }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $payment->midtrans_transaction_id }}</td>
                            <td class="px-6 py-4 uppercase text-xs font-semibold text-gray-600">{{ str_replace('_', ' ', $payment->payment_type ?? 'midtrans_snap') }}</td>
                            <td class="px-6 py-4 font-bold text-primary-green">Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $payment->status === 'settlement' ? 'bg-green-100 text-primary-green' : ($payment->status === 'pending' ? 'bg-secondary-yellow/40 text-primary-green' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ $payment->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">{{ $payments->links() }}</div>
    </div>
@endsection
