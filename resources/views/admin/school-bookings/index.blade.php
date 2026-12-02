@extends('layouts.admin')

@section('title', 'Pengajuan Sekolah – The Nice Park Admin')
@section('page_title', 'Pengajuan Kunjungan Sekolah')

@section('content')
    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-primary-green">Daftar Pengajuan Paket Sekolah</h3>
            <a href="{{ route('admin.school-packages.index') }}" class="px-4 py-2 rounded-full bg-cream-bg text-primary-green text-xs font-bold hover:bg-secondary-yellow transition">
                Kelola Paket Sekolah
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Kode Booking</th>
                        <th class="px-6 py-3.5">Sekolah / PIC</th>
                        <th class="px-6 py-3.5">Paket &amp; Peserta</th>
                        <th class="px-6 py-3.5">Tgl Kunjungan</th>
                        <th class="px-6 py-3.5">Total</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($bookings as $order)
                        <tr class="hover:bg-cream-bg/40 transition">
                            <td class="px-6 py-4 font-bold text-primary-green">{{ $order->booking_code }}</td>
                            <td class="px-6 py-4">
                                <span class="font-semibold block">{{ $order->customer_name ?? $order->user?->name ?? '-' }}</span>
                                <span class="text-xs text-gray-400">{{ $order->customer_phone ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">
                                @foreach ($order->items as $item)
                                    @if ($item->schoolPackage)
                                        <div><strong>{{ $item->schoolPackage->name }}</strong> ({{ $item->quantity }} siswa)</div>
                                    @endif
                                @endforeach
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $order->visit_date?->format('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold text-primary-green">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'paid' ? 'bg-green-100 text-primary-green' : ($order->status === 'pending' ? 'bg-secondary-yellow/40 text-primary-green' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-primary-green font-semibold hover:underline">Detail</a>
                                <a href="{{ route('admin.orders.edit', $order) }}" class="text-accent-turquoise font-semibold hover:underline">Ubah Status</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada pengajuan kunjungan sekolah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">{{ $bookings->links() }}</div>
    </div>
@endsection
