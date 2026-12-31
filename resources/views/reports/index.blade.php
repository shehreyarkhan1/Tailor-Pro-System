@extends('layouts.app')
@section('title', 'Reports')
@section('subtitle', \Carbon\Carbon::parse($from)->format('d M Y') . ' — ' . \Carbon\Carbon::parse($to)->format('d M Y'))

@section('content')
<div class="space-y-6 pt-2">

    <!-- Filters -->
    <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm ring-1 ring-black/5 no-print">
        <form method="GET" class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-black/45 mb-1">From Date</label>
                <input type="date" name="from" value="{{ $from }}"
                    class="w-full sm:w-auto px-3.5 py-2 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
            </div>
            <div>
                <label class="block text-xs font-medium text-black/45 mb-1">To Date</label>
                <input type="date" name="to" value="{{ $to }}"
                    class="w-full sm:w-auto px-3.5 py-2 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
            </div>
            <button type="submit"
                class="px-5 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-medium hover:bg-[var(--color-thread-teal-dark)]">
                Apply Filter
            </button>
            <a href="{{ route('reports.index') }}"
                class="px-4 py-2 rounded-lg border border-black/10 text-sm font-medium text-black/60 hover:bg-black/5 text-center">
                This Month
            </a>
            <button type="button" onclick="window.print()"
                class="sm:ml-auto px-4 py-2 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a1 1 0 001-1v-4a1 1 0 00-1-1H9a1 1 0 00-1 1v4a1 1 0 001 1zm8-12V5a1 1 0 00-1-1H8a1 1 0 00-1 1v4h10z" />
                </svg>
                Print Report
            </button>
        </form>
    </div>

    <!-- Summary KPI cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $kpis = [
                ['label' => 'Revenue Collected', 'value' => 'Rs. ' . number_format($revenueCollected), 'accent' => 'leaf'],
                ['label' => 'Total Billed', 'value' => 'Rs. ' . number_format($totalBilled), 'accent' => 'thread-teal'],
                ['label' => 'Pending Dues (All Time)', 'value' => 'Rs. ' . number_format($pendingDues), 'accent' => 'terracotta'],
                ['label' => 'Orders in Period', 'value' => number_format($ordersCount), 'accent' => 'thread-gold'],
            ];
        @endphp
        @foreach ($kpis as $kpi)
            <div class="relative bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5 overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-[var(--color-{{ $kpi['accent'] }})]"></div>
                <p class="text-xs font-medium text-black/45 uppercase tracking-wide">{{ $kpi['label'] }}</p>
                <p class="font-display text-2xl font-semibold mt-1.5 text-[var(--color-ink)]">{{ $kpi['value'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- Revenue Chart + Order Status Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
            <h3 class="font-display text-lg font-semibold mb-1">Daily Revenue Collected</h3>
            <div class="text-[var(--color-thread-teal)] stitch-line w-10 mb-4"></div>
            <canvas id="dailyRevenueChart" height="95"></canvas>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
            <h3 class="font-display text-lg font-semibold mb-1">Order Status Breakdown</h3>
            <div class="text-[var(--color-thread-gold)] stitch-line w-10 mb-4"></div>
            <div class="space-y-3">
                @php
                    $statuses = [
                        'pending' => 'Pending',
                        'cutting' => 'Cutting',
                        'stitching' => 'Stitching',
                        'finishing' => 'Finishing',
                        'ready' => 'Ready',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ];
                    $maxStatus = max($statusBreakdown->max() ?? 1, 1);
                @endphp
                @foreach ($statuses as $key => $label)
                    @php $count = $statusBreakdown[$key] ?? 0; @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-black/60">{{ $label }}</span>
                            <span class="font-mono text-black/45">{{ $count }}</span>
                        </div>
                        <div class="h-1.5 bg-black/5 rounded-full overflow-hidden">
                            <div class="h-full bg-[var(--color-thread-teal)] rounded-full" style="width: {{ ($count / $maxStatus) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Staff Workload + Top Customers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-black/5">
                <h3 class="font-display text-lg font-semibold">Karigar Workload</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                            <th class="px-6 py-3 font-medium">Name</th>
                            <th class="px-6 py-3 font-medium">Role</th>
                            <th class="px-6 py-3 font-medium text-center">Active</th>
                            <th class="px-6 py-3 font-medium text-center">Delivered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @forelse ($staffWorkload as $member)
                            <tr>
                                <td class="px-6 py-3 font-medium">{{ $member->name }}</td>
                                <td class="px-6 py-3 text-black/55">{{ $member->roleLabel() }}</td>
                                <td class="px-6 py-3 text-center font-mono font-semibold text-[var(--color-thread-teal)]">{{ $member->active_orders_count }}</td>
                                <td class="px-6 py-3 text-center font-mono text-black/60">{{ $member->delivered_orders_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-black/40">Koi staff member nahi mila.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-black/5">
                <h3 class="font-display text-lg font-semibold">Top Customers</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                            <th class="px-6 py-3 font-medium">Customer</th>
                            <th class="px-6 py-3 font-medium text-center">Orders</th>
                            <th class="px-6 py-3 font-medium text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @forelse ($topCustomers as $customer)
                            <tr class="hover:bg-black/[0.02] cursor-pointer" onclick="window.location='{{ route('customers.show', $customer) }}'">
                                <td class="px-6 py-3 font-medium">{{ $customer->name }}</td>
                                <td class="px-6 py-3 text-center font-mono text-black/60">{{ $customer->period_orders_count }}</td>
                                <td class="px-6 py-3 text-right font-mono font-semibold">Rs. {{ number_format($customer->period_total_spent ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-6 py-8 text-center text-black/40">Is period mein koi orders nahi hain.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Overdue Orders -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between">
            <h3 class="font-display text-lg font-semibold">Overdue Orders</h3>
            <span class="text-xs font-mono text-[var(--color-terracotta)]">{{ $overdueOrders->count() }} overdue</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                        <th class="px-6 py-3 font-medium">Order #</th>
                        <th class="px-6 py-3 font-medium">Customer</th>
                        <th class="px-6 py-3 font-medium">Karigar</th>
                        <th class="px-6 py-3 font-medium">Due Date</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($overdueOrders as $order)
                        <tr class="hover:bg-black/[0.02] cursor-pointer" onclick="window.location='{{ route('orders.show', $order) }}'">
                            <td class="px-6 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                            <td class="px-6 py-3 font-medium">{{ $order->customer->name }}</td>
                            <td class="px-6 py-3 text-black/55">{{ $order->assignedStaff?->name ?? 'Unassigned' }}</td>
                            <td class="px-6 py-3 text-[var(--color-terracotta)] font-medium">{{ $order->delivery_date->format('d M Y') }}</td>
                            <td class="px-6 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium ring-1 {{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-black/40">Shabash! Koi overdue order nahi hai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const reportCtx = document.getElementById('dailyRevenueChart');
    const reportLabels = {!! json_encode($dailyRevenue->pluck('day')->map(fn ($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!};
    const reportData = {!! json_encode($dailyRevenue->pluck('total')) !!};

    new Chart(reportCtx, {
        type: 'bar',
        data: {
            labels: reportLabels.length ? reportLabels : ['No Data'],
            datasets: [{
                label: 'Revenue (Rs.)',
                data: reportData.length ? reportData : [0],
                backgroundColor: 'rgba(15, 92, 86, 0.85)',
                borderRadius: 6,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<style media="print">
    aside, header, .no-print { display: none !important; }
</style>
@endsection
