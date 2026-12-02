<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceController extends Controller
{
    /**
     * Display detailed financial data, charts, and filtered transaction ledger.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $from = (string) $request->query('from', now()->subDays(29)->toDateString());
        $to = (string) $request->query('to', now()->toDateString());
        $search = trim((string) $request->query('search', ''));

        $baseQuery = Order::with(['user', 'payment', 'items.ticket', 'items.schoolPackage'])
            ->when($from !== '', fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%");
                });
            });

        $orders = (clone $baseQuery)->latest()->paginate(15)->withQueryString();

        $summaryOrders = Order::query()
            ->when($from !== '', fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn ($q) => $q->whereDate('created_at', '<=', $to));

        $paidTotal = (float) (clone $summaryOrders)->where('status', 'paid')->sum('total_amount');
        $pendingTotal = (float) (clone $summaryOrders)->where('status', 'pending')->sum('total_amount');
        $cancelledTotal = (float) (clone $summaryOrders)->whereIn('status', ['cancelled', 'refunded'])->sum('total_amount');
        $paidCount = (clone $summaryOrders)->where('status', 'paid')->count();

        // Build daily chart series within the selected date range (capped at 60 days for readability)
        $rangeStart = Carbon::parse($from !== '' ? $from : now()->subDays(29)->toDateString())->startOfDay();
        $rangeEnd = Carbon::parse($to !== '' ? $to : now()->toDateString())->endOfDay();
        if ($rangeStart->diffInDays($rangeEnd) > 60) {
            $rangeStart = $rangeEnd->copy()->subDays(60)->startOfDay();
        }

        $dailyRows = Order::where('status', 'paid')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->get(['created_at', 'total_amount'])
            ->groupBy(fn (Order $o) => $o->created_at->format('Y-m-d'));

        $chartLabels = [];
        $chartRevenue = [];
        $cursor = $rangeStart->copy();
        while ($cursor->lte($rangeEnd)) {
            $key = $cursor->format('Y-m-d');
            $chartLabels[] = $cursor->format('d M');
            $chartRevenue[] = (float) ($dailyRows->get($key)?->sum('total_amount') ?? 0);
            $cursor->addDay();
        }

        // Payment channel breakdown from settled payments
        $paymentChannels = Payment::where('status', 'settlement')
            ->select(DB::raw("COALESCE(payment_type, 'midtrans_snap') as channel"), DB::raw('SUM(amount) as total'))
            ->groupBy('channel')
            ->pluck('total', 'channel')
            ->toArray();

        $ticketRevenue = (float) OrderItem::whereNotNull('ticket_id')
            ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
            ->selectRaw('SUM(quantity * price) as total')
            ->value('total');

        $packageRevenue = (float) OrderItem::whereNotNull('school_package_id')
            ->whereHas('order', fn ($q) => $q->where('status', 'paid'))
            ->selectRaw('SUM(quantity * price) as total')
            ->value('total');

        return view('admin.finance.index', [
            'orders' => $orders,
            'filters' => compact('status', 'from', 'to', 'search'),
            'summary' => [
                'paid_total' => $paidTotal,
                'pending_total' => $pendingTotal,
                'cancelled_total' => $cancelledTotal,
                'paid_count' => $paidCount,
                'ticket_revenue' => $ticketRevenue,
                'package_revenue' => $packageRevenue,
            ],
            'charts' => [
                'labels' => $chartLabels,
                'revenue' => $chartRevenue,
                'channel_labels' => array_map(fn ($k) => strtoupper(str_replace('_', ' ', $k)), array_keys($paymentChannels)),
                'channel_totals' => array_map('floatval', array_values($paymentChannels)),
            ],
        ]);
    }

    /**
     * Export filtered financial transactions as a CSV download.
     */
    public function export(Request $request): StreamedResponse
    {
        $status = (string) $request->query('status', '');
        $from = (string) $request->query('from', '');
        $to = (string) $request->query('to', '');

        $rows = Order::with(['user', 'payment'])
            ->when($from !== '', fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $filename = 'the-nice-park-finance-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Booking Code', 'Date', 'Customer Name', 'Email', 'Visit Date', 'Status', 'Payment Channel', 'Total Amount (IDR)']);

            foreach ($rows as $order) {
                fputcsv($handle, [
                    $order->booking_code,
                    $order->created_at?->format('Y-m-d H:i'),
                    $order->customer_name ?? $order->user?->name ?? 'Guest',
                    $order->customer_email ?? $order->user?->email ?? '-',
                    $order->visit_date?->format('Y-m-d') ?? '-',
                    strtoupper($order->status),
                    $order->payment?->payment_type ?? 'midtrans_snap',
                    $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
