<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $invoice->invoice_number }} — {{ $shopSettings['name'] }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #111;
            background: #f3f4f6;
            padding: 20px;
        }
        .actions {
            max-width: 80mm;
            margin: 0 auto 12px;
            display: flex;
            gap: 8px;
        }
        .actions a, .actions button {
            flex: 1;
            padding: 8px 10px;
            border-radius: 6px;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111;
        }
        .actions button {
            background: #0F5C56;
            color: #fff;
            border-color: #0F5C56;
        }
        .receipt {
            width: 80mm;
            margin: 0 auto;
            background: #fff;
            padding: 6mm 5mm;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: 700; }
        .title { font-size: 16px; font-weight: 700; letter-spacing: 0.5px; }
        .muted { font-size: 10px; color: #555; }
        .divider {
            border-top: 1px dashed #333;
            margin: 8px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 6px;
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
        }
        th {
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            border-bottom: 1px dashed #333;
            padding-bottom: 4px;
        }
        td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 11px;
        }
        .total-row {
            font-size: 13px;
            font-weight: 700;
            margin-top: 4px;
        }
        .status-badge {
            display: inline-block;
            margin-top: 6px;
            padding: 2px 8px;
            border: 1px solid #111;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        @page {
            size: 80mm auto;
            margin: 0;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .actions { display: none !important; }
            .receipt {
                width: 80mm;
                box-shadow: none;
                margin: 0;
                padding: 4mm 4mm;
            }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('invoices.show', $invoice) }}">← Back</a>
        <button type="button" onclick="window.print()">Print Receipt</button>
    </div>

    <div class="receipt">
        <div class="center">
            <div class="title">{{ $shopSettings['name'] }}</div>
            <div class="muted">{{ $shopSettings['city'] }}@if($shopSettings['phone']) · {{ $shopSettings['phone'] }}@endif</div>
            @if ($shopSettings['address'])
                <div class="muted">{{ $shopSettings['address'] }}</div>
            @endif
            <div class="divider"></div>
            <div class="bold">CUSTOMER RECEIPT</div>
        </div>

        <div class="divider"></div>

        <div class="row"><span>Invoice:</span><span class="bold">{{ $invoice->invoice_number }}</span></div>
        <div class="row"><span>Order:</span><span>{{ $invoice->order->order_number }}</span></div>
        <div class="row"><span>Date:</span><span>{{ $invoice->issue_date->format('d M Y') }}</span></div>
        <div class="row"><span>Delivery:</span><span class="bold">{{ $invoice->order->delivery_date->format('d M Y') }}</span></div>

        <div class="divider"></div>

        <div class="row"><span>Customer:</span><span class="bold">{{ $invoice->order->customer->name }}</span></div>
        <div class="row"><span>Phone:</span><span>{{ $invoice->order->customer->phone }}</span></div>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="center">Qty</th>
                    <th class="right">Amt</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->order->items as $item)
                    <tr>
                        <td>
                            {{ $item->item_name }}
                            @if ($item->fabric_style)
                                <br><span class="muted">{{ $item->fabric_style }}</span>
                            @endif
                        </td>
                        <td class="center">{{ $item->quantity }}</td>
                        <td class="right">{{ number_format($item->lineTotal()) }}</td>
                    </tr>
                @endforeach
                @foreach ($invoice->order->styleSelections as $selection)
                    @if ($selection->option && $selection->option->extra_price > 0)
                        <tr>
                            <td>+ {{ $selection->option->name }}</td>
                            <td class="center">1</td>
                            <td class="right">{{ number_format($selection->option->extra_price) }}</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        @if ((float) $invoice->order->discount_amount > 0 || (float) $invoice->order->tax_amount > 0)
            <div class="row"><span>Subtotal:</span><span>Rs. {{ number_format($invoice->order->subtotal) }}</span></div>
        @endif
        @if ((float) $invoice->order->discount_amount > 0)
            <div class="row"><span>Discount:</span><span>- Rs. {{ number_format($invoice->order->discount_amount) }}</span></div>
        @endif
        @if ((float) $invoice->order->tax_amount > 0)
            <div class="row"><span>Tax ({{ rtrim(rtrim(number_format($invoice->order->tax_percent, 2), '0'), '.') }}%):</span><span>+ Rs. {{ number_format($invoice->order->tax_amount) }}</span></div>
        @endif
        <div class="row"><span>Total Amount:</span><span class="bold">Rs. {{ number_format($invoice->amount) }}</span></div>
        <div class="row"><span>Paid Amount:</span><span>Rs. {{ number_format($invoice->paid_amount) }}</span></div>
        <div class="row total-row"><span>Balance Due:</span><span>Rs. {{ number_format($invoice->balanceDue()) }}</span></div>

        <div class="center">
            <span class="status-badge">{{ strtoupper($invoice->status) }}</span>
        </div>

        <div class="divider"></div>

        <div class="center muted">
            {{ $shopSettings['invoice_footer'] }}<br>
            Delivery ke waqt yeh slip sath layen.
        </div>
    </div>
</body>
</html>
