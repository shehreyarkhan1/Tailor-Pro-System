@extends('layouts.app')
@section('title', $order->order_number)
@section('subtitle', 'Order placed ' . $order->order_date->format('d M Y'))

@section('content')
    <div class="pt-2 grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="lg:col-span-2 space-y-5">
            <!-- Status timeline -->
            <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-display text-lg font-semibold">Order Progress</h3>
                    @if ($order->priority === 'urgent')
                        <span
                            class="px-2.5 py-1 rounded-full bg-[var(--color-terracotta)]/10 text-[var(--color-terracotta)] text-xs font-bold uppercase">Urgent</span>
                    @endif
                </div>

                @php
                    $steps = [
                        'pending' => 'Pending',
                        'cutting' => 'Cutting',
                        'stitching' => 'Stitching',
                        'finishing' => 'Finishing',
                        'ready' => 'Ready',
                        'delivered' => 'Delivered',
                    ];
                    $currentIndex = array_search($order->status, array_keys($steps));
                @endphp

                @if ($order->status === 'cancelled')
                    <div class="px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm font-medium ring-1 ring-red-200">The
                        Order has canceled .</div>
                @else
                    <div class="flex items-center">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, array_keys($steps));
                                $done = $idx <= $currentIndex;
                            @endphp
                            <div class="flex-1 flex flex-col items-center relative">
                                @if ($idx > 0)
                                    <div
                                        class="absolute right-1/2 top-3 h-0.5 w-full {{ $idx <= $currentIndex ? 'bg-[var(--color-thread-teal)]' : 'bg-black/10' }}">
                                    </div>
                                @endif
                                <div
                                    class="relative z-10 w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold {{ $done ? 'bg-[var(--color-thread-teal)] text-white' : 'bg-black/10 text-black/40' }}">
                                    @if ($done && $idx < $currentIndex)
                                        ✓@else{{ $idx + 1 }}
                                    @endif
                                </div>
                                <span
                                    class="mt-2 text-[11px] font-medium {{ $done ? 'text-[var(--color-thread-teal)]' : 'text-black/40' }} text-center">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if (Route::has('orders.status'))
                    <form method="POST" action="{{ route('orders.status', $order) }}"
                        class="mt-6 pt-5 border-t border-black/5 flex items-center gap-3">
                        @csrf @method('PATCH')
                        <label class="text-sm font-medium text-black/60">Update Status:</label>
                        <select name="status" onchange="this.form.submit()"
                            class="px-3 py-2 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            @foreach (array_merge($steps, ['cancelled' => 'Cancelled']) as $key => $label)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>

            <!-- Items -->
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-black/5 overflow-hidden">
                <div class="px-6 py-4 border-b border-black/5">
                    <h3 class="font-display text-lg font-semibold">Items</h3>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-black/40 border-b border-black/5">
                            <th class="px-6 py-3 font-medium">Item</th>
                            <th class="px-6 py-3 font-medium">Fabric</th>
                            <th class="px-6 py-3 font-medium text-center">Qty</th>
                            <th class="px-6 py-3 font-medium text-right">Unit Price</th>
                            <th class="px-6 py-3 font-medium text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-6 py-3.5 font-medium">{{ $item->item_name }}</td>
                                <td class="px-6 py-3.5 text-black/50">{{ $item->fabric_style ?? '—' }}</td>
                                <td class="px-6 py-3.5 text-center font-mono">{{ $item->quantity }}</td>
                                <td class="px-6 py-3.5 text-right font-mono">Rs. {{ number_format($item->unit_price, 0) }}
                                </td>
                                <td class="px-6 py-3.5 text-right font-mono font-semibold">Rs.
                                    {{ number_format($item->lineTotal(), 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($order->styleSelections->isNotEmpty())
                <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
                    <h3 class="font-display text-lg font-semibold mb-4">Style Selection</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($order->styleSelections as $selection)
                            <div
                                class="flex items-center gap-3 p-3 rounded-xl bg-[var(--color-cloth)] ring-1 ring-black/5">
                                @if ($selection->option->icon_path)
                                    <span class="w-20 h-20 rounded-2xl shrink-0 flex items-center justify-center bg-gradient-to-b from-white to-[var(--color-cloth)]/60 shadow-sm ring-1 ring-black/10 p-2 overflow-hidden">
                                        <img src="{{ $selection->option->iconUrl() }}" class="w-full h-full object-contain mix-blend-multiply" alt="{{ $selection->option->name }}"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                        <span class="w-9 h-9 rounded-full hidden" style="background-color: {{ $selection->option->swatch_color ?? '#E5E5E5' }}"></span>
                                    </span>
                                @else
                                    <span class="w-16 h-16 rounded-full shrink-0 ring-2 ring-white shadow-sm"
                                        style="background-color: {{ $selection->option->swatch_color ?? '#E5E5E5' }}"></span>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <span
                                        class="block text-[10px] uppercase tracking-wide text-black/40">{{ $selection->category->name }}</span>
                                    <span
                                        class="block text-sm font-semibold leading-tight truncate">{{ $selection->option->name }}</span>
                                </div>
                                @if ($selection->option->extra_price > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 ring-1 ring-amber-600/20 text-[11px] font-mono font-semibold shrink-0">+Rs.
                                        {{ number_format($selection->option->extra_price) }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($order->measurement)
                <div class="bg-white rounded-xl p-6 shadow-sm ring-1 ring-black/5">
                    <h3 class="font-display text-lg font-semibold mb-4">Measurement Used</h3>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-y-3">
                        @foreach (['length' => 'Length', 'chest' => 'Chest', 'waist' => 'Waist', 'shoulder' => 'Shoulder', 'sleeve_length' => 'Sleeve', 'collar' => 'Collar', 'shalwar_length' => 'Shalwar', 'paincha' => 'Paincha'] as $field => $label)
                            @if ($order->measurement->$field)
                                <div>
                                    <p class="text-[10px] uppercase text-black/35">{{ $label }}</p>
                                    <p class="font-mono font-medium text-sm">{{ $order->measurement->$field }}"</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-5">
            <!-- Customer card -->
            <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5">
                <p class="text-xs uppercase tracking-wide text-black/40 mb-3">Customer</p>
                @if (Route::has('customers.show'))
                    <a href="{{ route('customers.show', $order->customer) }}"
                        class="flex items-center gap-3 hover:opacity-80">
                        <div
                            class="w-11 h-11 rounded-full bg-[var(--color-thread-teal)]/10 text-[var(--color-thread-teal)] flex items-center justify-center font-display font-semibold">
                            {{ strtoupper(substr($order->customer->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ $order->customer->name }}</p>
                            <p class="text-xs text-black/40">{{ $order->customer->phone }}</p>
                        </div>
                    </a>
                @endif
                @php
                    $trackingUrl = $order->trackingUrl();
                    $orderMessage = $order->status === 'ready'
                        ? "Assalam-o-Alaikum {$order->customer->name}, aapka order {$order->order_number} tayyar hai! Delivery/pickup ke liye tashreef le aayen. Remaining balance: Rs. " . number_format($order->remainingAmount()) . ".\nTrack order: {$trackingUrl}"
                        : "Assalam-o-Alaikum {$order->customer->name}, aapke order {$order->order_number} ka current status: " . ucfirst($order->status) . ". Delivery date: " . $order->delivery_date->format('d M Y') . ".\nTrack order: {$trackingUrl}";
                    $waOrderUrl = $order->customer->whatsappUrl($orderMessage);
                @endphp
                @if ($waOrderUrl)
                    <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener noreferrer"
                        class="mt-4 w-full flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
                        WhatsApp Update
                    </a>
                @endif

                <div class="mt-3 pt-3 border-t border-black/5" x-data="{ copied: false, url: @js($trackingUrl) }">
                    <p class="text-[10px] uppercase tracking-wide text-black/40 mb-1.5">Public Tracking Link</p>
                    <div class="flex gap-1.5">
                        <button type="button"
                            @click="navigator.clipboard.writeText(url); copied = true; setTimeout(() => copied = false, 2000)"
                            class="flex-1 px-3 py-1.5 rounded-lg border border-black/10 text-xs font-medium hover:bg-black/5 transition-colors">
                            <span x-show="!copied">Copy Link</span>
                            <span x-show="copied" x-cloak class="text-[var(--color-leaf)]">Copied ✓</span>
                        </button>
                        <a href="{{ $trackingUrl }}" target="_blank" rel="noopener noreferrer"
                            class="px-3 py-1.5 rounded-lg border border-black/10 text-xs font-medium text-[var(--color-thread-teal)] hover:bg-[var(--color-thread-teal)]/5 transition-colors">
                            Open ↗
                        </a>
                    </div>
                </div>
            </div>

            <!-- Assign staff -->
            <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5">
                <p class="text-xs uppercase tracking-wide text-black/40 mb-3">Assigned Karigar</p>
                @if (auth()->user()?->hasRole('admin', 'manager') && Route::has('orders.assign'))
                    <form method="POST" action="{{ route('orders.assign', $order) }}">
                        @csrf @method('PATCH')
                        <select name="assigned_staff_id" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-lg border border-black/10 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-thread-teal)]">
                            <option value="">— Unassigned —</option>
                            @foreach ($staff as $s)
                                <option value="{{ $s->id }}" @selected($order->assigned_staff_id === $s->id)>{{ $s->name }}
                                    ({{ $s->roleLabel() }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                @else
                    <p class="text-sm font-medium">{{ $order->assignedStaff?->name ?? 'Unassigned' }}</p>
                @endif
            </div>

            <!-- Payment summary -->
            <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5">
                <p class="text-xs uppercase tracking-wide text-black/40 mb-3">Payment Summary</p>
                <div class="space-y-2 text-sm">
                    @if ((float) $order->discount_amount > 0 || (float) $order->tax_amount > 0)
                        <div class="flex justify-between"><span class="text-black/50">Subtotal</span><span
                                class="font-mono">Rs. {{ number_format($order->subtotal) }}</span></div>
                    @endif
                    @if ((float) $order->discount_amount > 0)
                        <div class="flex justify-between"><span class="text-black/50">Discount
                                @if($order->discount_type === 'percent')({{ rtrim(rtrim(number_format($order->discount_value, 2), '0'), '.') }}%)@endif</span><span
                                class="font-mono text-[var(--color-leaf)]">- Rs. {{ number_format($order->discount_amount) }}</span></div>
                    @endif
                    @if ((float) $order->tax_amount > 0)
                        <div class="flex justify-between"><span class="text-black/50">Tax ({{ rtrim(rtrim(number_format($order->tax_percent, 2), '0'), '.') }}%)</span><span
                                class="font-mono">+ Rs. {{ number_format($order->tax_amount) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span class="text-black/50">Total Amount</span><span
                            class="font-mono font-semibold">Rs. {{ number_format($order->total_amount) }}</span></div>
                    <div class="flex justify-between"><span class="text-black/50">Advance Paid</span><span
                            class="font-mono">Rs. {{ number_format($order->advance_paid) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-black/5"><span
                            class="font-medium">Remaining</span><span
                            class="font-mono font-bold text-[var(--color-terracotta)]">Rs.
                            {{ number_format($order->remainingAmount()) }}</span></div>
                </div>

                @if ($order->invoice)
                    @if (Route::has('invoices.show'))
                        <a href="{{ route('invoices.show', $order->invoice) }}"
                            class="mt-4 block text-center px-4 py-2 rounded-lg bg-[var(--color-cloth-dim)] text-sm font-medium hover:bg-black/5">
                            View Invoice #{{ $order->invoice->invoice_number }}
                        </a>
                    @endif
                @elseif (auth()->user()?->hasRole('admin', 'manager') && Route::has('invoices.create'))
                    <a href="{{ route('invoices.create', $order) }}"
                        class="mt-4 block text-center px-4 py-2 rounded-lg bg-[var(--color-thread-gold)] text-white text-sm font-semibold hover:opacity-90">
                        Generate Invoice
                    </a>
                @endif
            </div>

            @if ($order->notes)
                <div class="bg-white rounded-xl p-5 shadow-sm ring-1 ring-black/5">
                    <p class="text-xs uppercase tracking-wide text-black/40 mb-2">Notes</p>
                    <p class="text-sm text-black/60">{{ $order->notes }}</p>
                </div>
            @endif

            @if (Route::has('orders.job-card'))
                <a href="{{ route('orders.job-card', $order) }}"
                    class="block w-full text-center px-4 py-2 rounded-lg border border-black/10 bg-white text-sm font-medium hover:bg-black/5">
                    Print Job Card / Naap Slip
                </a>
            @endif

            @if (auth()->user()?->hasRole('admin', 'manager'))
                @if (Route::has('orders.edit'))
                    <a href="{{ route('orders.edit', $order) }}"
                        class="block w-full text-center px-4 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)]">
                        Edit Order
                    </a>
                @endif
                @if (Route::has('orders.destroy'))
                    <form method="POST" action="{{ route('orders.destroy', $order) }}"
                        onsubmit="return confirm('Kya aap sure hain?');">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-full text-center px-4 py-2 rounded-lg border border-[var(--color-terracotta)]/30 text-[var(--color-terracotta)] text-sm font-medium hover:bg-[var(--color-terracotta)]/5">
                            Delete Order
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>
@endsection
