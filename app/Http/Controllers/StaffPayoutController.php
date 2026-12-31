<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Staff;
use App\Models\StaffPayout;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StaffPayoutController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        try {
            $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        } catch (\Throwable) {
            $month = now()->format('Y-m');
            $monthStart = now()->startOfMonth();
        }
        $monthEnd = $monthStart->copy()->endOfMonth();

        $from = $monthStart->toDateString();
        $to = $monthEnd->toDateString();

        $payouts = StaffPayout::with(['staff', 'order', 'recorder'])
            ->whereDate('payout_date', '>=', $from)
            ->whereDate('payout_date', '<=', $to)
            ->when($request->staff_id, fn ($q) => $q->where('staff_id', $request->staff_id))
            ->when($request->type, fn ($q) => $q->where('type', $request->type))
            ->orderByDesc('payout_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $monthTotals = StaffPayout::whereDate('payout_date', '>=', $from)
            ->whereDate('payout_date', '<=', $to)
            ->get()
            ->groupBy('type')
            ->map(fn ($group) => (float) $group->sum('amount'));

        $totalPaid = (float) ($monthTotals['salary'] ?? 0)
            + (float) ($monthTotals['commission'] ?? 0)
            + (float) ($monthTotals['advance'] ?? 0)
            + (float) ($monthTotals['bonus'] ?? 0)
            - (float) ($monthTotals['deduction'] ?? 0);

        $staffList = Staff::withSum([
            'payouts as paid_this_month' => fn ($q) => $q
                ->whereDate('payout_date', '>=', $from)
                ->whereDate('payout_date', '<=', $to)
                ->whereIn('type', ['salary', 'commission', 'advance', 'bonus']),
        ], 'amount')
            ->withSum([
                'payouts as deductions_this_month' => fn ($q) => $q
                    ->whereDate('payout_date', '>=', $from)
                    ->whereDate('payout_date', '<=', $to)
                    ->where('type', 'deduction'),
            ], 'amount')
            ->withCount([
                'orders as delivered_this_month' => fn ($q) => $q
                    ->where('status', 'delivered')
                    ->whereDate('order_date', '>=', $from)
                    ->whereDate('order_date', '<=', $to),
            ])
            ->orderBy('name')
            ->get();

        $recentOrders = Order::latest()->take(50)->get(['id', 'order_number']);

        return view('staff-payouts.index', compact(
            'month',
            'payouts',
            'monthTotals',
            'totalPaid',
            'staffList',
            'recentOrders'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'order_id' => 'nullable|exists:orders,id',
            'type' => 'required|in:salary,commission,advance,bonus,deduction',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,jazzcash,easypaisa,bank_transfer,other',
            'payout_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['recorded_by'] = $request->user()?->id;

        $payout = StaffPayout::create($validated);
        $staffName = $payout->staff?->name ?? 'Staff';

        ActivityLog::record(
            'payout.recorded',
            "{$payout->typeLabel()} of Rs. ".number_format($payout->amount)." recorded for {$staffName}",
            $payout
        );

        return back()->with('success', 'Karigar payout successfully record ho gaya!');
    }

    public function destroy(StaffPayout $staffPayout)
    {
        $staffName = $staffPayout->staff?->name ?? 'Staff';
        $amount = (float) $staffPayout->amount;
        $label = $staffPayout->typeLabel();

        $staffPayout->delete();

        ActivityLog::record('payout.deleted', "{$label} of Rs. ".number_format($amount)." deleted for {$staffName}");

        return back()->with('success', 'Payout entry delete kar di gayi.');
    }
}
