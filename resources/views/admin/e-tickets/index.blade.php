@extends('layouts.admin')

@section('title', 'E-Tickets – The Nice Park Admin')
@section('page_title', 'Validasi Token & Digital E-Tickets')

@section('content')
    <div class="space-y-6">
        {{-- Single-Use Token Validator --}}
        <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 p-6 sm:p-7">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-extrabold uppercase tracking-wider mb-2">
                        Gate Check-In (Sekali Pakai)
                    </span>
                    <h3 class="text-lg font-extrabold text-primary-green">Validasi Token / Kode E-Ticket</h3>
                    <p class="text-xs text-gray-500">Masukkan atau scan kode booking untuk memvalidasi tiket. Setiap token hanya dapat digunakan 1 kali.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.e-tickets.validate-token') }}" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="text"
                       name="token"
                       value="{{ old('token') }}"
                       placeholder="Contoh: ORD-SEED-001"
                       required
                       autofocus
                       class="flex-1 rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm font-mono uppercase px-4 py-3" />
                <button type="submit"
                        class="px-7 py-3 rounded-xl bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm shadow-md transition shrink-0">
                    Validasi &amp; Gunakan Token
                </button>
            </form>
            @error('token')
                <p class="mt-2 text-xs text-red-600 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Issued E-Tickets Table --}}
        <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-extrabold text-primary-green">Daftar E-Ticket</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Token / Booking Code</th>
                            <th class="px-6 py-3.5">Visitor</th>
                            <th class="px-6 py-3.5">Visit Date</th>
                            <th class="px-6 py-3.5">Qty</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($eTickets as $ticket)
                            <tr class="hover:bg-cream-bg/40 transition">
                                <td class="px-6 py-4 font-mono font-bold text-primary-green">{{ $ticket->booking_code }}</td>
                                <td class="px-6 py-4">{{ $ticket->customer_name }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $ticket->visit_date?->format('d M Y') ?? '-' }}</td>
                                <td class="px-6 py-4 font-bold">{{ $ticket->quantity }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $ticket->usage_status === 'used' ? 'bg-gray-100 text-gray-600' : ($ticket->usage_status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-primary-green') }}">
                                        {{ ucfirst($ticket->usage_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.e-tickets.show', $ticket) }}" class="text-primary-green font-semibold hover:underline">QR</a>
                                    @if ($ticket->usage_status === 'unused')
                                        <form action="{{ route('admin.e-tickets.check-in', $ticket) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-accent-turquoise font-semibold hover:underline">Check In</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">No e-tickets issued yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">{{ $eTickets->links() }}</div>
        </div>
    </div>
@endsection
