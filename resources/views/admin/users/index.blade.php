@extends('layouts.admin')

@section('title', 'Pengguna – The Nice Park Admin')
@section('page_title', 'Data Pengguna & Pengunjung')

@section('content')
    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg font-extrabold text-primary-green">Daftar Akun Terdaftar</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Nama</th>
                        <th class="px-6 py-3.5">Email</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">Total Pesanan</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-cream-bg/40 transition">
                            <td class="px-6 py-4 font-bold text-primary-green">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $user->is_admin ? 'bg-secondary-yellow text-primary-green' : 'bg-cream-bg text-primary-green' }}">
                                    {{ $user->is_admin ? 'Admin' : 'Visitor' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $user->orders_count }}</td>
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ $user->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada pengguna terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">{{ $users->links() }}</div>
    </div>
@endsection
