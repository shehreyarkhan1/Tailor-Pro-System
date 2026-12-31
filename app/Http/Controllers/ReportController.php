<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $revenueCollected = (float) Invoice::whereDate('issue_date', '>=', $from)->whereDate('issue_date', '<=', $to)->sum('paid_amount');
        $totalBilled = (float) Invoice::whereDate('issue_date', '>=', $from)->whereDate('issue_date', '<=', $to)->sum('amount');
        $pendingDues = (float) Invoice::where('status', '!=', 'paid')->sum(DB::raw('amount - paid_amount'));
        $ordersCount = Order::whereDate('order_date', '>=', $from)->whereDate('order_date', '<=', $to)->count();

        $dailyRevenue = Invoice::select(DB::raw('DATE(issue_date) as day'), DB::raw('SUM(paid_amount) as total'))
            ->whereDate('issue_date', '>=', $from)
            ->whereDate('issue_date', '<=', $to)
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $statusBreakdown = Order::select('status', DB::raw('count(*) as total'))
            ->whereDate('order_date', '>=', $from)
            ->whereDate('order_date', '<=', $to)
            ->groupBy('status')
            ->pluck('total', 'status');

        $staffWorkload = Staff::withCount([
            'orders as active_orders_count' => fn ($q) => $q->whereNotIn('status', ['delivered', 'cancelled']),
            'orders as delivered_orders_count' => fn ($q) => $q->where('status', 'delivered')
                ->whereDate('order_date', '>=', $from)
                ->whereDate('order_date', '<=', $to),
        ])
            ->orderByDesc('active_orders_count')
            ->orderBy('name')
            ->get();

        $topCustomers = Customer::whereHas('orders', fn ($q) => $q->whereDate('order_date', '>=', $from)->whereDate('order_date', '<=', $to))
            ->withCount([
                'orders as period_orders_count' => fn ($q) => $q->whereDate('order_date', '>=', $from)->whereDate('order_date', '<=', $to),
            ])
            ->withSum([
                'orders as period_total_spent' => fn ($q) => $q->whereDate('order_date', '>=', $from)->whereDate('order_date', '<=', $to),
            ], 'total_amount')
            ->orderByDesc('period_total_spent')
            ->take(10)
            ->get();

        $overdueOrders = Order::with(['customer', 'assignedStaff'])
            ->whereNotIn('status', ['delivered', 'cancelled'])
            ->whereDate('delivery_date', '<', now()->toDateString())
            ->orderBy('delivery_date')
            ->take(15)
            ->get();

        return view('reports.index', compact(
            'from',
            'to',
            'revenueCollected',
            'totalBilled',
            'pendingDues',
            'ordersCount',
            'dailyRevenue',
            'statusBreakdown',
            'staffWorkload',
            'topCustomers',
            'overdueOrders'
        ));
    }
}
