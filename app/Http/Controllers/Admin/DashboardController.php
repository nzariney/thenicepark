<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard with operational counts and financial charts.
     */
    public function index(): View
    {
        $stats = [
            'tickets' => Ticket::count(),
            'orders' => Order::count(),
            'destinations' => Destination::count(),
            'packages' => SchoolPackage::count(),
        ];

        $totalRevenue = (float) Order::where('status', 'paid')->sum('total_amount');
        $monthlyRevenue = (float) Order::where('status', 'paid')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('total_amount');
        $pendingRevenue = (float) Order::where('status', 'pending')->sum('total_amount');
        $paidOrdersCount = Order::where('status', 'paid')->count();
        $averageOrderValue = $paidOrdersCount > 0 ? $totalRevenue / $paidOrdersCount : 0.0;

        // Build 14-day revenue and order count series
        $startDate = now()->subDays(13)->startOfDay();
        $paidDaily = Order::where('status', 'paid')
            ->where('created_at', '>=', $startDate)
            ->get(['created_at', 'total_amount'])
            ->groupBy(fn (Order $order) => $order->created_at->format('Y-m-d'));

        $dailyLabels = [];
        $dailyRevenue = [];
        $dailyOrders = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $group = $paidDaily->get($key, collect());
            $dailyLabels[] = $day->format('d M');
            $dailyRevenue[] = (float) $group->sum('total_amount');
            $dailyOrders[] = $group->count();
        }

        // Build 6-month revenue series
        $monthStart = now()->subMonths(5)->startOfMonth();
        $paidMonthly = Order::where('status', 'paid')
            ->where('created_at', '>=', $monthStart)
            ->get(['created_at', 'total_amount'])
            ->groupBy(fn (Order $order) => $order->created_at->format('Y-m'));

        $monthlyLabels = [];
        $monthlyRevenueSeries = [];
        for ($m = 5; $m >= 0; $m--) {
            $month = Carbon::now()->subMonths($m);
            $key = $month->format('Y-m');
            $group = $paidMonthly->get($key, collect());
            $monthlyLabels[] = $month->format('M Y');
            $monthlyRevenueSeries[] = (float) $group->sum('total_amount');
        }

        // Order status counts for doughnut chart
        $statusBreakdown = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Category revenue split (General Tickets vs School Packages)
        $ticketRevenue = (float) OrderItem::whereNotNull('ticket_id')
            ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
            ->selectRaw('SUM(quantity * price) as total')
            ->value('total');

        $packageRevenue = (float) OrderItem::whereNotNull('school_package_id')
            ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
            ->selectRaw('SUM(quantity * price) as total')
            ->value('total');

        $recentOrders = Order::with(['user', 'payment', 'items.ticket', 'items.schoolPackage'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'financial' => [
                'total_revenue' => $totalRevenue,
                'monthly_revenue' => $monthlyRevenue,
                'pending_revenue' => $pendingRevenue,
                'paid_orders' => $paidOrdersCount,
                'average_order_value' => $averageOrderValue,
            ],
            'charts' => [
                'daily_labels' => $dailyLabels,
                'daily_revenue' => $dailyRevenue,
                'daily_orders' => $dailyOrders,
                'monthly_labels' => $monthlyLabels,
                'monthly_revenue' => $monthlyRevenueSeries,
                'status_labels' => ['Paid', 'Pending', 'Cancelled', 'Refunded'],
                'status_counts' => [
                    $statusBreakdown['paid'] ?? 0,
                    $statusBreakdown['pending'] ?? 0,
                    $statusBreakdown['cancelled'] ?? 0,
                    $statusBreakdown['refunded'] ?? 0,
                ],
                'category_labels' => ['General Tickets', 'School Packages'],
                'category_revenue' => [$ticketRevenue, $packageRevenue],
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}
