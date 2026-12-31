@extends('layouts.app')
@section('title', 'Karigar Payouts')
@section('subtitle', 'Monthly salaries, commissions, advances / udhaar aur deductions')

@section('content')
<div class="pt-2 space-y-6">

    <!-- Month & Filter Bar -->
    <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm ring-1 ring-black/5">
        <form method="GET" class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-black/45 mb-1">Month</label>
                <input type="month" name="month" value="{{ $month }}"
                    class="w-full sm:w-auto px-3.5 py-2 rounded-lg border border-black/10 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
            </div>
            <div>
                <label class="block text-xs font-medium text-black/45 mb-1">Karigar</label>
                <select name="staff_id" onchange="this.form.submit()"
                    class="w-full sm:w-auto px-3 py-2 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    <option value="">Sab Karigar</option>
                    @foreach ($staffList as $s)
                        <option value="{{ $s->id }}" @selected((string) request('staff_id') === (string) $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-black/45 mb-1">Type</label>
                <select name="type" onchange="this.form.submit()"
                    class="w-full sm:w-auto px-3 py-2 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    <option value="">Sab Types</option>
                    @foreach (['salary' => 'Salary', 'commission' => 'Commission', 'advance' => 'Advance / Udhaar', 'bonus' => 'Bonus', 'deduction' => 'Deduction'] as $val => $label)
                        <option value="{{ $val }}" @selected(request('type') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                class="px-5 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-medium hover:bg-[var(--color-thread-teal-dark)]">
                Apply
            </button>
        </form>
    </div>

    <!-- Summary KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $kpis = [
                ['label' => 'Net Paid This Month', 'value' => 'Rs. ' . number_format($totalPaid), 'accent' => 'thread-teal'],
                ['label' => 'Salaries', 'value' => 'Rs. ' . number_format($monthTotals['salary'] ?? 0), 'accent' => 'leaf'],
                ['label' => 'Commissions', 'value' => 'Rs. ' . number_format($monthTotals['commission'] ?? 0), 'accent' => 'thread-gold'],
                ['label' => 'Advances / Udhaar', 'value' => 'Rs. ' . number_format($monthTotals['advance'] ?? 0), 'accent' => 'terracotta'],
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

    <!-- Record New Payout + Staff Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
            <h3 class="font-display text-lg font-semibold mb-1">Record Payout</h3>
            <div class="text-[var(--color-thread-gold)] stitch-line w-10 mb-4"></div>

            <form method="POST" action="{{ route('staff-payouts.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-black/55 mb-1">Karigar / Staff</label>
                    <select name="staff_id" required
                        class="w-full px-3 py-2 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                        <option value="">— Select Karigar —</option>
                        @foreach ($staffList as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->roleLabel() }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Type</label>
                        <select name="type" required
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            <option value="salary">Salary</option>
                            <option value="commission">Commission</option>
                            <option value="advance">Advance / Udhaar</option>
                            <option value="bonus">Bonus</option>
                            <option value="deduction">Deduction</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Method</label>
                        <select name="payment_method" required
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            <option value="cash">Cash</option>
                            <option value="jazzcash">JazzCash</option>
                            <option value="easypaisa">EasyPaisa</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Amount (Rs.)</label>
                        <input type="number" name="amount" step="0.01" min="0.01" required placeholder="0"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-black/55 mb-1">Date</label>
                        <input type="date" name="payout_date" value="{{ now()->toDateString() }}" required
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-black/55 mb-1">Link Order (optional)</label>
                    <select name="order_id"
                        class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                        <option value="">— None —</option>
                        @foreach ($recentOrders as $ord)
                            <option value="{{ $ord->id }}">{{ $ord->order_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-black/55 mb-1">Notes (optional)</label>
                    <input type="text" name="notes" placeholder="e.g. Eid advance, per-suit commission"
                        class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                </div>
                <button type="submit"
                    class="w-full px-4 py-2.5 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)]">
                    Save Payout Entry
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-black/5">
                <h3 class="font-display text-lg font-semibold">Karigar Monthly Summary</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                            <th class="px-6 py-3 font-medium">Karigar</th>
                            <th class="px-6 py-3 font-medium text-center">Delivered</th>
                            <th class="px-6 py-3 font-medium text-right">Base Salary</th>
                            <th class="px-6 py-3 font-medium text-right">Net Paid</th>
                            <th class="px-6 py-3 font-medium text-right">Remaining</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @forelse ($staffList as $s)
                            @php
                                $netPaid = (float) ($s->paid_this_month ?? 0) - (float) ($s->deductions_this_month ?? 0);
                                $baseSalary = (float) ($s->monthly_salary ?? 0);
                                $remaining = max(0, $baseSalary - $netPaid);
                            @endphp
                            <tr>
                                <td class="px-6 py-3">
                                    <p class="font-medium">{{ $s->name }}</p>
                                    <p class="text-[11px] text-black/40">{{ $s->roleLabel() }}</p>
                                </td>
                                <td class="px-6 py-3 text-center font-mono text-black/60">{{ $s->delivered_this_month }}</td>
                                <td class="px-6 py-3 text-right font-mono text-black/65">Rs. {{ number_format($baseSalary) }}</td>
                                <td class="px-6 py-3 text-right font-mono font-semibold text-[var(--color-leaf)]">Rs. {{ number_format($netPaid) }}</td>
                                <td class="px-6 py-3 text-right font-mono font-semibold {{ $remaining > 0 ? 'text-[var(--color-terracotta)]' : 'text-black/40' }}">
                                    Rs. {{ number_format($remaining) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-black/40">Koi staff member nahi mila.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payout History Ledger -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between">
            <h3 class="font-display text-lg font-semibold">Payout History</h3>
            <span class="px-2.5 py-0.5 rounded-full bg-[var(--color-cloth)] font-mono text-xs text-black/55">
                {{ $payouts->total() }} entries
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                        <th class="px-6 py-3 font-medium">Date</th>
                        <th class="px-6 py-3 font-medium">Karigar</th>
                        <th class="px-6 py-3 font-medium">Type</th>
                        <th class="px-6 py-3 font-medium">Method</th>
                        <th class="px-6 py-3 font-medium">Notes / Order</th>
                        <th class="px-6 py-3 font-medium text-right">Amount</th>
                        @if (auth()->user()?->isAdmin())
                            <th class="px-6 py-3 font-medium text-right">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($payouts as $payout)
                        <tr>
                            <td class="px-6 py-3 font-mono text-xs text-black/60 whitespace-nowrap">{{ $payout->payout_date->format('d M Y') }}</td>
                            <td class="px-6 py-3 font-medium whitespace-nowrap">{{ $payout->staff?->name ?? '—' }}</td>
                            <td class="px-6 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold ring-1 {{ $payout->typeBadgeColor() }}">
                                    {{ $payout->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-xs text-black/55">{{ $payout->methodLabel() }}</td>
                            <td class="px-6 py-3 text-xs text-black/55">
                                @if ($payout->order)
                                    <span class="font-mono text-[var(--color-thread-teal)]">{{ $payout->order->order_number }}</span>
                                @endif
                                @if ($payout->order && $payout->notes) · @endif
                                {{ $payout->notes }}
                                @if (! $payout->order && ! $payout->notes) — @endif
                            </td>
                            <td class="px-6 py-3 text-right font-mono font-semibold {{ $payout->type === 'deduction' ? 'text-[var(--color-terracotta)]' : 'text-[var(--color-ink)]' }}">
                                {{ $payout->type === 'deduction' ? '-' : '' }}Rs. {{ number_format($payout->amount) }}
                            </td>
                            @if (auth()->user()?->isAdmin())
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('staff-payouts.destroy', $payout) }}"
                                        onsubmit="return confirm('Ye payout entry delete karain?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[var(--color-terracotta)] hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()?->isAdmin() ? 7 : 6 }}" class="px-6 py-10 text-center text-black/40">
                                Is month mein koi payout record nahi hua.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $payouts->links() }}</div>
</div>
@endsection
