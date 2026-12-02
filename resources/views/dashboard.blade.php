<x-app-layout>
    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-8">
            {{-- Welcome Banner --}}
            <div class="bg-primary-green text-white rounded-3xl p-7 sm:p-9 shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-extrabold uppercase tracking-wider mb-3">
                        Visitor Dashboard
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Welcome back, {{ Auth::user()->name }}!</h1>
                    <p class="mt-1.5 text-sm text-white/80">Manage your tickets, track Midtrans payments, and access your E-Tickets for The Nice Park.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('tickets.index') }}" class="inline-flex items-center gap-2 bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold text-sm px-6 py-3 rounded-full shadow-md transition">
                        <span>Book New Ticket</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white font-semibold text-sm px-5 py-3 rounded-full transition">
                        <span>Profile Settings</span>
                    </a>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Total Bookings</div>
                    <div class="mt-2 text-3xl font-extrabold text-primary-green">{{ Auth::user()->orders()->count() }}</div>
                </div>
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Active E-Tickets</div>
                    <div class="mt-2 text-3xl font-extrabold text-primary-green">{{ Auth::user()->eTickets()->where('payment_status', 'paid')->count() }}</div>
                </div>
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Pending Payment</div>
                    <div class="mt-2 text-3xl font-extrabold text-amber-600">{{ Auth::user()->orders()->where('status', 'pending')->count() }}</div>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-extrabold text-primary-green">Recent Ticket Orders</h2>
                    <a href="{{ route('orders.index') }}" class="text-sm font-bold text-primary-green hover:text-accent-turquoise transition">View All Orders &rarr;</a>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-cream-bg/40 transition">
                            <div>
                                <div class="flex items-center gap-3">
                                    <span class="font-extrabold text-primary-green">{{ $order->booking_code }}</span>
                                    <span class="px-3 py-0.5 rounded-full text-xs font-bold {{ $order->status === 'paid' ? 'bg-green-100 text-primary-green' : ($order->status === 'pending' ? 'bg-secondary-yellow/40 text-primary-green' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">
                                    Visit: {{ $order->visit_date?->format('d M Y') ?? '-' }} &bull;
                                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-primary-green hover:bg-accent-turquoise text-white text-xs font-bold transition">
                                {{ $order->status === 'pending' ? 'Complete Payment' : 'View E-Ticket' }}
                            </a>
                        </div>
                    @empty
                        <div class="p-10 text-center text-gray-500 text-sm">
                            You have no ticket bookings yet.
                            <a href="{{ route('tickets.index') }}" class="font-bold text-primary-green underline ml-1">Explore Tickets</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
