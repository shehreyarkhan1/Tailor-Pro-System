<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track {{ $order->order_number }} — {{ $shopSettings['name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-display: 'Fraunces', serif;
            --font-sans: 'Inter', sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --color-ink: #1C2321;
            --color-cloth: #FAF7F0;
            --color-thread-teal: #0F5C56;
            --color-thread-teal-dark: #0A3F3B;
            --color-thread-gold: #C08829;
            --color-terracotta: #B23A2E;
            --color-leaf: #2F7D52;
        }
        body {
            font-family: var(--font-sans);
            background-color: var(--color-cloth);
            color: var(--color-ink);
        }
        .font-display { font-family: var(--font-display); }
        .font-mono { font-family: var(--font-mono); }
    </style>
</head>
<body class="antialiased min-h-screen py-8 px-4">
    <div class="max-w-xl mx-auto space-y-5">
        <!-- Shop Header -->
        <div class="text-center space-y-2">
            @if ($shopSettings['logo_url'])
                <div class="w-14 h-14 mx-auto rounded-2xl bg-white shadow-sm ring-1 ring-black/10 p-2 flex items-center justify-center overflow-hidden">
                    <img src="{{ $shopSettings['logo_url'] }}" alt="{{ $shopSettings['name'] }}" class="w-full h-full object-contain">
                </div>
            @else
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[var(--color-thread-teal-dark)] text-[var(--color-thread-gold)] flex items-center justify-center font-display text-2xl font-bold shadow-sm">
                    {{ strtoupper(substr($shopSettings['name'], 0, 1)) }}
                </div>
            @endif
            <div>
                <h1 class="font-display text-2xl font-semibold">{{ $shopSettings['name'] }}</h1>
                <p class="text-xs uppercase tracking-widest text-black/45">{{ $shopSettings['tagline'] }}</p>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-black/5 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] uppercase tracking-wide text-black/40">Order Number</p>
                    <p class="font-mono text-lg font-bold text-[var(--color-thread-teal)]">{{ $order->order_number }}</p>
                    <p class="text-sm text-black/60 mt-0.5">{{ $order->customer->name }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold ring-1 {{ $order->statusColor() }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    @if ($order->priority === 'urgent')
                        <p class="text-[10px] font-bold uppercase text-[var(--color-terracotta)] mt-1.5">Urgent Order</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-4 border-t border-black/5 text-sm">
                <div>
                    <p class="text-[11px] uppercase tracking-wide text-black/40">Order Date</p>
                    <p class="font-mono font-medium mt-0.5">{{ $order->order_date->format('d M Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[11px] uppercase tracking-wide text-black/40">Expected Delivery</p>
                    <p class="font-mono font-bold text-[var(--color-ink)] mt-0.5">{{ $order->delivery_date->format('d M Y') }}</p>
                </div>
            </div>

            <!-- Progress Timeline -->
            @php
                $steps = [
                    'pending' => 'Order Received',
                    'cutting' => 'Cutting',
                    'stitching' => 'Stitching',
                    'finishing' => 'Finishing & Press',
                    'ready' => 'Ready for Pickup',
                    'delivered' => 'Delivered',
                ];
                $currentIndex = array_search($order->status, array_keys($steps));
            @endphp

            <div class="pt-4 border-t border-black/5">
                <p class="text-xs uppercase tracking-wide font-semibold text-black/45 mb-4">Order Progress</p>

                @if ($order->status === 'cancelled')
                    <div class="p-4 rounded-xl bg-red-50 text-red-700 ring-1 ring-red-200 text-sm font-medium text-center">
                        Yeh order cancel kar diya gaya hai.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, array_keys($steps));
                                $isDone = $idx <= $currentIndex;
                                $isCurrent = $idx === $currentIndex;
                            @endphp
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded-full shrink-0 flex items-center justify-center text-xs font-bold
                                    {{ $isCurrent ? 'bg-[var(--color-thread-teal)] text-white ring-4 ring-[var(--color-thread-teal)]/15' : ($isDone ? 'bg-[var(--color-leaf)] text-white' : 'bg-black/5 text-black/35') }}">
                                    @if ($isDone && ! $isCurrent)
                                        ✓
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm {{ $isCurrent ? 'font-bold text-[var(--color-thread-teal)]' : ($isDone ? 'font-medium text-[var(--color-ink)]' : 'text-black/40') }}">
                                        {{ $label }}
                                    </p>
                                </div>
                                @if ($isCurrent)
                                    <span class="text-[10px] font-bold uppercase tracking-wide text-[var(--color-thread-teal)]">Current</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Items Summary -->
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-black/5 space-y-3">
            <p class="text-xs uppercase tracking-wide font-semibold text-black/45">Items</p>
            <div class="divide-y divide-black/5">
                @foreach ($order->items as $item)
                    <div class="py-2.5 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-medium">{{ $item->item_name }}</p>
                            @if ($item->fabric_style)
                                <p class="text-xs text-black/45">{{ $item->fabric_style }}</p>
                            @endif
                        </div>
                        <span class="font-mono text-xs text-black/60">× {{ $item->quantity }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Summary -->
        @php
            $paid = $order->invoice ? (float) $order->invoice->paid_amount : (float) $order->advance_paid;
            $remaining = max(0, (float) $order->total_amount - $paid);
        @endphp
        <div class="bg-white rounded-2xl p-6 shadow-sm ring-1 ring-black/5 space-y-2 text-sm">
            <p class="text-xs uppercase tracking-wide font-semibold text-black/45 mb-2">Payment Summary</p>
            <div class="flex justify-between">
                <span class="text-black/55">Total Amount</span>
                <span class="font-mono font-semibold">{{ $shopSettings['currency'] }} {{ number_format($order->total_amount) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-black/55">Paid</span>
                <span class="font-mono text-[var(--color-leaf)]">{{ $shopSettings['currency'] }} {{ number_format($paid) }}</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-black/5 font-semibold">
                <span>Remaining Balance</span>
                <span class="font-mono {{ $remaining > 0 ? 'text-[var(--color-terracotta)]' : 'text-[var(--color-leaf)]' }}">
                    {{ $shopSettings['currency'] }} {{ number_format($remaining) }}
                </span>
            </div>
        </div>

        <!-- Shop Contact -->
        @php
            $shopPhoneRaw = $shopSettings['whatsapp'] ?: $shopSettings['phone'];
            $shopDigits = $shopPhoneRaw ? preg_replace('/\D+/', '', $shopPhoneRaw) : '';
            if ($shopDigits && str_starts_with($shopDigits, '0')) {
                $shopDigits = '92' . substr($shopDigits, 1);
            }
            $shopWaUrl = $shopDigits
                ? 'https://wa.me/' . $shopDigits . '?text=' . rawurlencode("Assalam-o-Alaikum, mujhe order {$order->order_number} ke baray mein maloomat chahiye.")
                : null;
        @endphp
        @if ($shopWaUrl)
            <a href="{{ $shopWaUrl }}" target="_blank" rel="noopener noreferrer"
                class="block w-full text-center px-5 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition-colors shadow-sm">
                WhatsApp par Rabta Karain
            </a>
        @endif

        <p class="text-center text-xs text-black/35 pt-2">
            {{ $shopSettings['city'] }}@if($shopSettings['phone']) · {{ $shopSettings['phone'] }}@endif
        </p>
    </div>
</body>
</html>
