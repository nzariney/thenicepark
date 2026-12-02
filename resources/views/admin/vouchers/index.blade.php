@extends('layouts.admin')

@section('title', 'Vouchers – The Nice Park Admin')
@section('page_title', 'Promo Vouchers')

@section('content')
    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-primary-green">Manage Vouchers</h3>
            <a href="{{ route('admin.vouchers.create') }}" class="px-5 py-2.5 rounded-full bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white text-xs font-bold shadow-sm transition">
                + Add Voucher
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Code</th>
                        <th class="px-6 py-3.5">Discount</th>
                        <th class="px-6 py-3.5">Min. Order</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Expires</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($vouchers as $voucher)
                        <tr class="hover:bg-cream-bg/40 transition">
                            <td class="px-6 py-4 font-mono font-extrabold text-primary-green">{{ $voucher->code }}</td>
                            <td class="px-6 py-4 font-semibold">
                                {{ $voucher->type === 'percentage' ? number_format((float) $voucher->value, 0).'%' : 'Rp'.number_format((float) $voucher->value, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $voucher->min_transaction ? 'Rp'.number_format((float) $voucher->min_transaction, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $voucher->is_active ? 'bg-green-100 text-primary-green' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $voucher->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $voucher->expires_at?->format('d M Y') ?? 'Never' }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="text-primary-green font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" class="inline" onsubmit="return confirm('Delete this voucher?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">No vouchers created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">{{ $vouchers->links() }}</div>
    </div>
@endsection
