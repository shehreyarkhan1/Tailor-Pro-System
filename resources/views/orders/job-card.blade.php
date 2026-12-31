@extends('layouts.app')
@section('title', 'Job Card — ' . $order->order_number)
@section('subtitle', 'Workshop / Karigar Naap Slip')

@section('content')
<div class="pt-2 max-w-3xl mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3 no-print">
        <a href="{{ route('orders.show', $order) }}"
            class="px-4 py-2 rounded-lg border border-black/10 text-sm font-medium hover:bg-black/5">
            ← Back to Order
        </a>
        <button onclick="window.print()"
            class="px-5 py-2 rounded-lg bg-[var(--color-thread-teal)] text-white text-sm font-semibold hover:bg-[var(--color-thread-teal-dark)] flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a1 1 0 001-1v-4a1 1 0 00-1-1H9a1 1 0 00-1 1v4a1 1 0 001 1zm8-12V5a1 1 0 00-1-1H8a1 1 0 00-1 1v4h10z" />
            </svg>
            Print Job Card
        </button>
    </div>

    <div id="printable-job-card" class="bg-white rounded-xl p-6 sm:p-8 shadow-sm ring-1 ring-black/10 space-y-6">
        <!-- Header -->
        <div class="flex items-start justify-between border-b-2 border-dashed border-black/15 pb-5">
            <div>
                <p class="font-display text-2xl font-bold text-[var(--color-ink)]">{{ $shopSettings['name'] }}</p>
                <p class="text-xs uppercase tracking-widest text-black/45 mt-0.5">Workshop Job Card / Naap Slip</p>
            </div>
            <div class="text-right">
                <p class="font-mono text-lg font-bold text-[var(--color-thread-teal)]">{{ $order->order_number }}</p>
                @if ($order->priority === 'urgent')
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-[var(--color-terracotta)] text-white text-[11px] font-bold uppercase tracking-wide">
                        Urgent
                    </span>
                @else
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-black/5 text-black/60 text-[11px] font-semibold uppercase tracking-wide">
                        Normal
                    </span>
                @endif
            </div>
        </div>

        <!-- Meta info -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-[11px] uppercase tracking-wide text-black/40">Customer</p>
                <p class="font-semibold mt-0.5">{{ $order->customer->name }}</p>
                <p class="text-xs font-mono text-black/50">{{ $order->customer->customer_code }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide text-black/40">Assigned Karigar</p>
                <p class="font-semibold mt-0.5">{{ $order->assignedStaff?->name ?? 'Unassigned' }}</p>
                <p class="text-xs text-black/50">{{ $order->assignedStaff?->roleLabel() ?? '—' }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide text-black/40">Order Date</p>
                <p class="font-mono font-medium mt-0.5">{{ $order->order_date->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wide text-black/40">Delivery Date</p>
                <p class="font-mono font-bold text-[var(--color-terracotta)] mt-0.5">{{ $order->delivery_date->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Garment Items -->
        <div>
            <p class="text-xs uppercase tracking-wide font-semibold text-black/50 mb-2">Garments / Items</p>
            <table class="w-full text-sm border border-black/10 rounded-lg overflow-hidden">
                <thead class="bg-black/[0.03]">
                    <tr class="text-left text-xs uppercase tracking-wide text-black/50">
                        <th class="px-4 py-2 font-medium">Item</th>
                        <th class="px-4 py-2 font-medium">Fabric / Color</th>
                        <th class="px-4 py-2 font-medium text-center">Qty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-4 py-2.5 font-medium">{{ $item->item_name }}</td>
                            <td class="px-4 py-2.5 text-black/65">{{ $item->fabric_style ?: '—' }}</td>
                            <td class="px-4 py-2.5 text-center font-mono font-bold">{{ $item->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Measurements -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs uppercase tracking-wide font-semibold text-black/50">Measurements (Inches)</p>
                @if ($order->measurement)
                    <span class="text-xs text-black/45">
                        {{ str_replace('_', ' ', ucfirst($order->measurement->garment_type)) }}
                    </span>
                @endif
            </div>

            @if ($order->measurement)
                @php
                    $fields = [
                        'length' => 'Length (Lambai)',
                        'chest' => 'Chest (Chaati)',
                        'waist' => 'Waist (Kamar)',
                        'hips' => 'Hips (Ghera)',
                        'shoulder' => 'Shoulder (Teera)',
                        'sleeve_length' => 'Sleeve (Bazu)',
                        'collar' => 'Collar (Gala)',
                        'armhole' => 'Armhole (Modha)',
                        'bicep' => 'Bicep (Dola)',
                        'shalwar_length' => 'Shalwar',
                        'paincha' => 'Paincha',
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach ($fields as $key => $label)
                        @if ($order->measurement->$key)
                            <div class="p-2.5 rounded-lg border border-black/10 bg-[var(--color-cloth)]/60">
                                <p class="text-[10px] uppercase tracking-wide text-black/45">{{ $label }}</p>
                                <p class="font-mono text-lg font-bold mt-0.5">{{ $order->measurement->$key }}"</p>
                            </div>
                        @endif
                    @endforeach
                </div>
                @if ($order->measurement->style_notes)
                    <div class="mt-3 p-3 rounded-lg bg-amber-50/70 border border-amber-200/70 text-sm">
                        <span class="font-semibold text-amber-900">Measurement Notes:</span>
                        <span class="text-amber-800">{{ $order->measurement->style_notes }}</span>
                    </div>
                @endif
            @else
                <div class="p-4 rounded-lg border border-dashed border-black/15 text-center text-sm text-black/40">
                    Is order ke saath koi saved measurement attached nahi hai.
                </div>
            @endif
        </div>

        <!-- Style Selections -->
        @if ($order->styleSelections->isNotEmpty())
            <div>
                <p class="text-xs uppercase tracking-wide font-semibold text-black/50 mb-2">Selected Styles</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($order->styleSelections as $selection)
                        <div class="flex items-center gap-2.5 p-2.5 rounded-lg border border-black/10">
                            @if ($selection->option->icon_path)
                                <span class="w-16 h-16 rounded-xl shrink-0 flex items-center justify-center bg-white ring-1 ring-black/10 p-1.5 overflow-hidden">
                                    <img src="{{ $selection->option->iconUrl() }}" class="w-full h-full object-contain mix-blend-multiply" alt=""
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                    <span class="w-7 h-7 rounded-full hidden" style="background-color: {{ $selection->option->swatch_color ?? '#E5E5E5' }}"></span>
                                </span>
                            @else
                                <span class="w-7 h-7 rounded-full shrink-0 ring-1 ring-black/10" style="background-color: {{ $selection->option->swatch_color ?? '#E5E5E5' }}"></span>
                            @endif
                            <div class="min-w-0">
                                <p class="text-[10px] uppercase tracking-wide text-black/40 truncate">{{ $selection->category->name }}</p>
                                <p class="text-sm font-semibold truncate">{{ $selection->option->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Notes & Sign-off -->
        @if ($order->notes)
            <div class="p-3.5 rounded-lg border border-black/10 bg-black/[0.02] text-sm">
                <p class="text-[11px] uppercase tracking-wide font-semibold text-black/45 mb-1">Order Instructions / Notes</p>
                <p class="text-black/80 whitespace-pre-line">{{ $order->notes }}</p>
            </div>
        @endif

        <div class="grid grid-cols-3 gap-4 pt-6 border-t border-dashed border-black/15 text-center text-[11px] text-black/45 uppercase tracking-wide">
            <div class="pt-6 border-b border-black/20">Cutting Sign</div>
            <div class="pt-6 border-b border-black/20">Stitching Sign</div>
            <div class="pt-6 border-b border-black/20">Finishing / QC</div>
        </div>
    </div>
</div>

<style media="print">
    aside, header, .no-print { display: none !important; }
    main { padding: 0 !important; }
    #printable-job-card { box-shadow: none !important; border: 1px solid #d1d5db; }
</style>
@endsection
