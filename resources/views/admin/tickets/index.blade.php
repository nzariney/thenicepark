@extends('layouts.admin')

@section('title', 'Tickets – The Nice Park Admin')
@section('page_title', 'Manage Park Tickets')

@section('content')
    <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-primary-green">Ticket Catalog</h3>
            <a href="{{ route('admin.tickets.create') }}"
               class="px-5 py-2.5 rounded-full bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white text-xs font-bold shadow-sm transition">
                + Add Ticket
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-primary-green text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Name</th>
                        <th class="px-6 py-3.5">Normal Price</th>
                        <th class="px-6 py-3.5">Promo Price</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-cream-bg/40 transition">
                            <td class="px-6 py-4 font-bold text-primary-green">{{ $ticket->name }}</td>
                            <td class="px-6 py-4">Rp{{ number_format((float) $ticket->price_normal, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ $ticket->price_promo ? 'Rp'.number_format((float) $ticket->price_promo, 0, ',', '.') : '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $ticket->is_active ? 'bg-green-100 text-primary-green' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $ticket->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.tickets.edit', $ticket) }}" class="text-primary-green font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" class="inline" onsubmit="return confirm('Delete this ticket?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No tickets created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">{{ $tickets->links() }}</div>
    </div>
@endsection
