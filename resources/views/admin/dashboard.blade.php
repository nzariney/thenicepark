@extends('layouts.admin')

@section('title', 'Admin Dashboard – The Nice Park')
@section('page_title', 'Dashboard & Financial Overview')

@section('content')
    <div class="space-y-8" x-data="{ chartMode: 'daily' }">
        {{-- Financial KPI Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="bg-primary-green text-white rounded-3xl p-6 shadow-lg">
                <div class="text-xs font-bold uppercase tracking-wider text-secondary-yellow">Total Paid Revenue</div>
                <div class="mt-2 text-2xl sm:text-3xl font-extrabold">
                    Rp{{ number_format($financial['total_revenue'], 0, ',', '.') }}
                </div>
                <p class="mt-1 text-xs text-white/75">{{ $financial['paid_orders'] }} settled orders</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                <div class="text-xs font-bold uppercase tracking-wider text-gray-500">This Month Revenue</div>
                <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-primary-green">
                    Rp{{ number_format($financial['monthly_revenue'], 0, ',', '.') }}
                </div>
                <p class="mt-1 text-xs text-accent-turquoise font-semibold">Active billing cycle</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Pending Midtrans</div>
                <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-600">
                    Rp{{ number_format($financial['pending_revenue'], 0, ',', '.') }}
                </div>
                <p class="mt-1 text-xs text-gray-500">Awaiting settlement</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-sm border border-primary-green/10">
                <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Avg. Order Value</div>
                <div class="mt-2 text-2xl sm:text-3xl font-extrabold text-primary-green">
                    Rp{{ number_format($financial['average_order_value'], 0, ',', '.') }}
                </div>
                <p class="mt-1 text-xs text-gray-500">Across paid bookings</p>
            </div>
        </div>

        {{-- Operational Quick Counts --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($stats as $label => $count)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-primary-green/10 flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-600 capitalize">{{ $label }}</span>
                    <span class="px-3 py-1 rounded-full bg-cream-bg text-primary-green font-extrabold text-sm">{{ $count }}</span>
                </div>
            @endforeach
        </div>

        {{-- Charts Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Revenue Trend Chart --}}
            <div class="lg:col-span-8 bg-white rounded-3xl shadow-md border border-primary-green/10 p-6 sm:p-7">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-extrabold text-primary-green">Revenue Trend</h3>
                        <p class="text-xs text-gray-500">Settled Midtrans &amp; park booking income</p>
                    </div>
                    <div class="inline-flex rounded-full bg-cream-bg p-1 border border-primary-green/10">
                        <button type="button"
                                @click="chartMode = 'daily'; window.updateDashboardRevenueChart('daily')"
                                :class="chartMode === 'daily' ? 'bg-primary-green text-white shadow-sm' : 'text-primary-green'"
                                class="px-4 py-1.5 rounded-full text-xs font-bold transition">
                            Last 14 Days
                        </button>
                        <button type="button"
                                @click="chartMode = 'monthly'; window.updateDashboardRevenueChart('monthly')"
                                :class="chartMode === 'monthly' ? 'bg-primary-green text-white shadow-sm' : 'text-primary-green'"
                                class="px-4 py-1.5 rounded-full text-xs font-bold transition">
                            Last 6 Months
                        </button>
                    </div>
                </div>
                <div class="relative h-72">
                    <canvas id="revenueTrendChart"></canvas>
                </div>
            </div>

            {{-- Category Split Chart --}}
            <div class="lg:col-span-4 bg-white rounded-3xl shadow-md border border-primary-green/10 p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-extrabold text-primary-green">Revenue by Category</h3>
                    <p class="text-xs text-gray-500 mb-4">General passes vs. school trips</p>
                </div>
                <div class="relative h-56">
                    <canvas id="categoryDoughnutChart"></canvas>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-semibold">
                    <a href="{{ route('admin.finance.index') }}" class="text-primary-green hover:text-accent-turquoise transition">
                        Open Full Financial Report &rarr;
                    </a>
                </div>
            </div>
        </div>

        {{-- Recent Orders Ledger --}}
        <div class="bg-white rounded-3xl shadow-md border border-primary-green/10 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-primary-green">Recent Financial Transactions</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-primary-green hover:text-accent-turquoise transition">Manage All Orders &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-cream-bg text-primary-green text-xs uppercase tracking-wider font-bold">
                        <tr>
                            <th class="px-6 py-3.5">Booking Code</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Channel</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-cream-bg/40 transition">
                                <td class="px-6 py-4 font-bold text-primary-green">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->booking_code }}</a>
                                </td>
                                <td class="px-6 py-4">{{ $order->customer_name ?? $order->user?->name ?? 'Guest' }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $order->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 uppercase text-xs font-semibold text-gray-600">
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
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">No transactions recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartData = @js($charts);
    const revenueCtx = document.getElementById('revenueTrendChart');
    let revenueChart = null;

    if (revenueCtx && typeof Chart !== 'undefined') {
        revenueChart = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: chartData.daily_labels,
                datasets: [{
                    label: 'Revenue (IDR)',
                    data: chartData.daily_revenue,
                    backgroundColor: 'rgba(7, 85, 28, 0.85)',
                    hoverBackgroundColor: '#13C9CE',
                    borderRadius: 8,
                    maxBarThickness: 36,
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

        window.updateDashboardRevenueChart = function (mode) {
            if (!revenueChart) return;
            if (mode === 'monthly') {
                revenueChart.data.labels = chartData.monthly_labels;
                revenueChart.data.datasets[0].data = chartData.monthly_revenue;
                revenueChart.data.datasets[0].backgroundColor = 'rgba(19, 201, 206, 0.85)';
            } else {
                revenueChart.data.labels = chartData.daily_labels;
                revenueChart.data.datasets[0].data = chartData.daily_revenue;
                revenueChart.data.datasets[0].backgroundColor = 'rgba(7, 85, 28, 0.85)';
            }
            revenueChart.update();
        };
    }

    const catCtx = document.getElementById('categoryDoughnutChart');
    if (catCtx && typeof Chart !== 'undefined') {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: chartData.category_labels,
                datasets: [{
                    data: chartData.category_revenue,
                    backgroundColor: ['#07551C', '#FFD21C'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.label + ': Rp' + new Intl.NumberFormat('id-ID').format(ctx.parsed)
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
