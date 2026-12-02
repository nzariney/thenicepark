@extends('layouts.admin')

@section('title', 'Financial Reports – The Nice Park')
@section('page_title', 'Financial Data & Analytics')

@section('content')
    <div class="space-y-8">
        {{-- Filter & Export Bar --}}
        <div class="bg-white rounded-3xl shadow-sm border border-primary-green/10 p-5 flex flex-col xl:flex-row xl:items-end justify-between gap-4">
            <form method="GET" action="{{ route('admin.finance.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 flex-1">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">From Date</label>
                    <input type="date" name="from" value="{{ $filters['from'] }}" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">To Date</label>
                    <input type="date" name="to" value="{{ $filters['to'] }}" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm">
                        <option value="">All Status</option>
                        <option value="paid" @selected($filters['status'] === 'paid')>Paid</option>
                        <option value="pending" @selected($filters['status'] === 'pending')>Pending</option>
                        <option value="cancelled" @selected($filters['status'] === 'cancelled')>Cancelled</option>
                        <option value="refunded" @selected($filters['status'] === 'refunded')>Refunded</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Code or customer..." class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm" />
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="w-full px-5 py-2.5 rounded-xl bg-primary-green hover:bg-accent-turquoise text-white text-sm font-bold transition">
                        Apply
                    </button>
                </div>
            </form>

            <a href="{{ route('admin.finance.export', request()->query()) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white text-sm font-bold shadow-sm transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Export CSV</span>
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-primary-green text-white rounded-3xl p-6 shadow-lg">
                <div class="text-xs font-bold uppercase tracking-wider text-secondary-yellow">Settled Income</div>
                <div class="mt-2 text-2xl font-extrabold">Rp{{ number_format($summary['paid_total'], 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-white/75">{{ $summary['paid_count'] }} paid orders in range</div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Pending Income</div>
                <div class="mt-2 text-2xl font-extrabold text-amber-600">Rp{{ number_format($summary['pending_total'], 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-gray-500">Open Midtrans invoices</div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Ticket Sales Total</div>
                <div class="mt-2 text-2xl font-extrabold text-primary-green">Rp{{ number_format($summary['ticket_revenue'], 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-gray-500">All-time paid passes</div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                <div class="text-xs font-bold uppercase tracking-wider text-gray-500">School Package Total</div>
                <div class="mt-2 text-2xl font-extrabold text-primary-green">Rp{{ number_format($summary['package_revenue'], 0, ',', '.') }}</div>
                <div class="mt-1 text-xs text-gray-500">All-time group bookings</div>
            </div>
        </div>

        {{-- Finance Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 bg-white rounded-3xl shadow-md border border-primary-green/10 p-6">
                <h3 class="text-lg font-extrabold text-primary-green mb-1">Daily Cashflow Trend</h3>
                <p class="text-xs text-gray-500 mb-5">Settled order amounts within selected date filter</p>
                <div class="relative h-72">
                    <canvas id="financeLineChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white rounded-3xl shadow-md border border-primary-green/10 p-6">
                <h3 class="text-lg font-extrabold text-primary-green mb-1">Payment Channels</h3>
                <p class="text-xs text-gray-500 mb-5">Midtrans settlement breakdown</p>
                <div class="relative h-64">
                    <canvas id="paymentChannelChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Filtered Ledger Table --}}
        <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-extrabold text-primary-green">Transaction Ledger</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-cream-bg text-primary-green text-xs uppercase tracking-wider font-bold">
                        <tr>
                            <th class="px-6 py-3.5">Booking Code</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Items</th>
                            <th class="px-6 py-3.5">Channel</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-cream-bg/40 transition">
                                <td class="px-6 py-4 font-bold text-primary-green">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->booking_code }}</a>
                                    <span class="block text-xs font-normal text-gray-400">{{ $order->created_at?->format('d M Y H:i') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold">{{ $order->customer_name ?? $order->user?->name ?? 'Guest' }}</span>
                                    <span class="block text-xs text-gray-400">{{ $order->customer_email ?? $order->user?->email }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->ticket?->name ?? $item->schoolPackage?->name ?? 'Pass' }} (&times;{{ $item->quantity }})</div>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 text-xs font-bold uppercase text-gray-600">
                                    {{ str_replace('_', ' ', $order->payment?->payment_type ?? 'midtrans') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order->status === 'paid' ? 'bg-green-100 text-primary-green' : ($order->status === 'pending' ? 'bg-secondary-yellow/40 text-primary-green' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-extrabold text-primary-green">
                                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">No financial records match the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const financeCharts = @js($charts);
    const lineEl = document.getElementById('financeLineChart');
    if (lineEl && typeof Chart !== 'undefined') {
        new Chart(lineEl, {
            type: 'line',
            data: {
                labels: financeCharts.labels,
                datasets: [{
                    label: 'Daily Income (IDR)',
                    data: financeCharts.revenue,
                    borderColor: '#07551C',
                    backgroundColor: 'rgba(19, 201, 206, 0.16)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#FFD21C',
                    pointBorderColor: '#07551C',
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => 'Rp' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => 'Rp' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(val)
                        },
                        grid: { color: 'rgba(7, 85, 28, 0.08)' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const chEl = document.getElementById('paymentChannelChart');
    if (chEl && typeof Chart !== 'undefined') {
        new Chart(chEl, {
            type: 'doughnut',
            data: {
                labels: financeCharts.channel_labels.length ? financeCharts.channel_labels : ['No Paid Data'],
                datasets: [{
                    data: financeCharts.channel_totals.length ? financeCharts.channel_totals : [1],
                    backgroundColor: ['#07551C', '#13C9CE', '#FFD21C', '#2E7D32', '#0097A7'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
