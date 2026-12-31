@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="pt-2 grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl p-8 shadow-sm ring-1 ring-black/5" id="printable-invoice">
            <div class="flex justify-between items-start pb-6 border-b border-black/10">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        @if ($shopSettings['logo_url'])
                            <div class="w-9 h-9 rounded-lg bg-[var(--color-cloth)] p-1 flex items-center justify-center overflow-hidden">
                                <img src="{{ $shopSettings['logo_url'] }}" alt="{{ $shopSettings['name'] }}" class="w-full h-full object-contain">
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-lg bg-[var(--color-thread-gold)] flex items-center justify-center font-display text-sm font-bold text-white">{{ strtoupper(substr($shopSettings['name'], 0, 1)) }}</div>
                        @endif
                        <span class="font-display text-lg font-semibold">{{ $shopSettings['name'] }}</span>
                    </div>
                    <p class="text-xs text-black/40">{{ $shopSettings['city'] }}@if($shopSettings['phone']) · {{ $shopSettings['phone'] }}@endif</p>
                    @if ($shopSettings['address'])
                        <p class="text-[11px] text-black/35 mt-0.5">{{ $shopSettings['address'] }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="font-display text-2xl font-semibold text-[var(--color-thread-teal)]">INVOICE</p>
                    <p class="font-mono text-sm text-black/50">{{ $invoice->invoice_number }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 py-6 border-b border-black/10">
                <div>
                    <p class="text-xs uppercase tracking-wide text-black/40 mb-1">Bill To</p>
                    <p class="font-semibold">{{ $invoice->order->customer->name }}</p>
                    <p class="text-sm text-black/50">{{ $invoice->order->customer->phone }}</p>
                    <p class="text-sm text-black/50">{{ $invoice->order->customer->address }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs uppercase tracking-wide text-black/40 mb-1">Order Ref</p>
                    <p class="font-mono text-sm">{{ $invoice->order->order_number }}</p>
                    <p class="text-xs uppercase tracking-wide text-black/40 mt-2 mb-1">Issue Date</p>
                    <p class="text-sm">{{ $invoice->issue_date->format('d M Y') }}</p>
                </div>
            </div>

            <table class="w-full text-sm my-6">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/10">
                        <th class="py-2 font-medium">Item</th>
                        <th class="py-2 font-medium text-center">Qty</th>
                        <th class="py-2 font-medium text-right">Price</th>
                        <th class="py-2 font-medium text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @foreach($invoice->order->items as $item)
                        <tr>
                            <td class="py-3">{{ $item->item_name }} <span class="text-black/40">({{ $item->fabric_style }})</span></td>
                            <td class="py-3 text-center font-mono">{{ $item->quantity }}</td>
                            <td class="py-3 text-right font-mono">{{ number_format($item->unit_price) }}</td>
                            <td class="py-3 text-right font-mono">{{ number_format($item->lineTotal()) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <div class="w-64 space-y-2 text-sm">
                    @if ((float) $invoice->order->discount_amount > 0 || (float) $invoice->order->tax_amount > 0)
                        <div class="flex justify-between"><span class="text-black/50">Subtotal</span><span class="font-mono">Rs. {{ number_format($invoice->order->subtotal) }}</span></div>
                    @endif
                    @if ((float) $invoice->order->discount_amount > 0)
                        <div class="flex justify-between"><span class="text-black/50">Discount</span><span class="font-mono text-[var(--color-leaf)]">- Rs. {{ number_format($invoice->order->discount_amount) }}</span></div>
                    @endif
                    @if ((float) $invoice->order->tax_amount > 0)
                        <div class="flex justify-between"><span class="text-black/50">Tax ({{ rtrim(rtrim(number_format($invoice->order->tax_percent, 2), '0'), '.') }}%)</span><span class="font-mono">+ Rs. {{ number_format($invoice->order->tax_amount) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span class="text-black/50">Total</span><span class="font-mono font-semibold">Rs. {{ number_format($invoice->amount) }}</span></div>
                    <div class="flex justify-between"><span class="text-black/50">Paid</span><span class="font-mono">Rs. {{ number_format($invoice->paid_amount) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-black/10 font-semibold"><span>Balance Due</span><span class="font-mono text-[var(--color-terracotta)]">Rs. {{ number_format($invoice->balanceDue()) }}</span></div>
                </div>
            </div>

            <p class="text-center text-xs text-black/30 mt-10 pt-6 border-t border-black/5">{{ $shopSettings['invoice_footer'] }}</p>
        </div>

        <!-- Payment History Ledger -->
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden mt-5 no-print">
            <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between">
                <h3 class="font-display text-lg font-semibold">Payment History</h3>
                <span class="px-2.5 py-0.5 rounded-full bg-[var(--color-cloth)] font-mono text-xs text-black/55">
                    {{ $invoice->payments->count() }} entries
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 font-medium">Method</th>
                            <th class="px-6 py-3 font-medium">Ref / Notes</th>
                            <th class="px-6 py-3 font-medium">Received By</th>
                            <th class="px-6 py-3 font-medium text-right">Amount</th>
                            @if (auth()->user()?->isAdmin())
                                <th class="px-6 py-3 font-medium text-right">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @forelse ($invoice->payments as $payment)
                            <tr>
                                <td class="px-6 py-3 font-mono text-xs text-black/65">{{ $payment->payment_date->format('d M Y') }}</td>
                                <td class="px-6 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold ring-1 {{ $payment->methodBadgeColor() }}">
                                        {{ $payment->methodLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-xs text-black/55">
                                    @if ($payment->reference)
                                        <span class="font-mono text-black/75">{{ $payment->reference }}</span>
                                    @endif
                                    @if ($payment->reference && $payment->notes)
                                        ·
                                    @endif
                                    {{ $payment->notes }}
                                    @if (! $payment->reference && ! $payment->notes)
                                        —
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-xs text-black/55">{{ $payment->receiver?->name ?? 'System' }}</td>
                                <td class="px-6 py-3 text-right font-mono font-semibold text-[var(--color-leaf)]">
                                    Rs. {{ number_format($payment->amount) }}
                                </td>
                                @if (auth()->user()?->isAdmin())
                                    <td class="px-6 py-3 text-right">
                                        <form method="POST" action="{{ route('invoices.payments.destroy', $payment) }}"
                                            onsubmit="return confirm('Ye payment entry delete karain?');">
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
                                <td colspan="{{ auth()->user()?->isAdmin() ? 6 : 5 }}" class="px-6 py-8 text-center text-black/40 text-sm">
                                    Abhi tak koi payment record nahi hui.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="space-y-5 no-print">
        <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5">
            <p class="text-xs uppercase tracking-wide text-black/40 mb-3">Status</p>
            @php
                $badge = match($invoice->status) {
                    'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                    'partial' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                    default => 'bg-red-50 text-red-700 ring-red-600/20',
                };
            @endphp
            <span class="inline-flex px-3 py-1.5 rounded-full text-sm font-medium ring-1 {{ $badge }}">{{ ucfirst($invoice->status) }}</span>
        </div>

        @if($invoice->balanceDue() > 0 && auth()->user()?->hasRole('admin', 'manager'))
            <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5">
                <p class="text-xs uppercase tracking-wide text-black/40 mb-3">Record Payment</p>
                <form method="POST" action="{{ route('invoices.payment', $invoice) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-medium text-black/50 mb-1">Amount (Max Rs. {{ number_format($invoice->balanceDue()) }})</label>
                        <input type="number" name="amount" step="0.01" min="0.01" max="{{ $invoice->balanceDue() }}"
                            value="{{ old('amount') }}" placeholder="Rs." required
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-medium text-black/50 mb-1">Method</label>
                            <select name="payment_method" required
                                class="w-full px-2.5 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                                <option value="cash">Cash</option>
                                <option value="jazzcash">JazzCash</option>
                                <option value="easypaisa">EasyPaisa</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-black/50 mb-1">Date</label>
                            <input type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}"
                                class="w-full px-2.5 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                        </div>
                    </div>
                    <div>
                        <input type="text" name="reference" value="{{ old('reference') }}" placeholder="Transaction ID / Slip # (optional)"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <div>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Notes (optional)"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 text-xs focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                    </div>
                    <button type="submit" class="w-full px-4 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)]">
                        Record Payment
                    </button>
                </form>
            </div>
        @endif

        <button onclick="window.print()" class="w-full px-4 py-2.5 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5 flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a1 1 0 001-1v-4a1 1 0 00-1-1H9a1 1 0 00-1 1v4a1 1 0 001 1zm8-12V5a1 1 0 00-1-1H8a1 1 0 00-1 1v4h10z"/></svg>
            Print Invoice
        </button>

        @if (Route::has('invoices.receipt'))
            <a href="{{ route('invoices.receipt', $invoice) }}"
                class="w-full px-4 py-2.5 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5 flex items-center justify-center gap-2">
                Thermal Receipt (80mm)
            </a>
        @endif

        @php
            $invoiceMsg = "Assalam-o-Alaikum {$invoice->order->customer->name}, aapka invoice {$invoice->invoice_number} (Order: {$invoice->order->order_number}) — Total: Rs. " . number_format($invoice->amount) . ", Paid: Rs. " . number_format($invoice->paid_amount) . ", Balance Due: Rs. " . number_format($invoice->balanceDue()) . ".";
            $waInvoiceUrl = $invoice->order->customer->whatsappUrl($invoiceMsg);
        @endphp
        @if ($waInvoiceUrl)
            <a href="{{ $waInvoiceUrl }}" target="_blank" rel="noopener noreferrer"
                class="w-full px-4 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 flex items-center justify-center gap-2 transition-colors">
                Send on WhatsApp
            </a>
        @endif
    </div>
</div>

<style media="print">
    aside, header, .no-print { display: none !important; }
    #printable-invoice { box-shadow: none !important; }
</style>
@endsection
