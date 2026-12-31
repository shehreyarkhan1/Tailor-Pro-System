<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('order.customer')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($query) use ($search) {
                    $query->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create(Order $order)
    {
        if ($order->invoice) {
            return redirect()->route('invoices.show', $order->invoice)
                ->with('success', 'Is order ka invoice pehle se bana hua hai.');
        }

        return view('invoices.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        if ($order->invoice) {
            return redirect()->route('invoices.show', $order->invoice)
                ->with('success', 'Is order ka invoice pehle se bana hua hai.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'issue_date' => 'required|date',
        ]);
        $status = 'unpaid';
        if ($validated['paid_amount'] >= $validated['amount']) {
            $status = 'paid';
        } elseif ($validated['paid_amount'] > 0) {
            $status = 'partial';
        }

        $invoice = DB::transaction(function () use ($order, $validated, $status, $request) {
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'order_id' => $order->id,
                'amount' => $validated['amount'],
                'paid_amount' => $validated['paid_amount'],
                'status' => $status,
                'issue_date' => $validated['issue_date'],
            ]);

            if ((float) $validated['paid_amount'] > 0) {
                $invoice->payments()->create([
                    'received_by' => $request->user()?->id,
                    'amount' => $validated['paid_amount'],
                    'payment_method' => 'cash',
                    'payment_date' => $validated['issue_date'],
                    'notes' => 'Initial payment at invoice creation',
                ]);
            }

            return $invoice;
        });

        ActivityLog::record('invoice.created', "Invoice {$invoice->invoice_number} created for {$order->order_number} (Rs. ".number_format($invoice->amount).')', $invoice);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice Create Successfully');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('order.customer', 'order.items', 'payments.receiver');

        return view('invoices.show', compact('invoice'));
    }

    public function receipt(Invoice $invoice)
    {
        $invoice->load('order.customer', 'order.items', 'order.styleSelections.option');

        return view('invoices.receipt', compact('invoice'));
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,jazzcash,easypaisa,bank_transfer,other',
            'payment_date' => 'nullable|date',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $balanceDue = $invoice->balanceDue();
        if ((float) $validated['amount'] > $balanceDue) {
            return back()->withErrors([
                'amount' => 'Payment amount remaining balance (Rs. '.number_format($balanceDue, 2).') se zyada nahi ho sakti.',
            ])->withInput();
        }

        DB::transaction(function () use ($invoice, $validated, $request) {
            $invoice->payments()->create([
                'received_by' => $request->user()?->id,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => $validated['payment_date'] ?? now()->toDateString(),
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $invoice->syncPaymentTotals();
        });

        ActivityLog::record(
            'payment.recorded',
            "Payment of Rs. ".number_format($validated['amount'])." ({$validated['payment_method']}) recorded for {$invoice->invoice_number}",
            $invoice
        );

        return back()->with('success', 'Payment recorded successfully');
    }

    public function destroyPayment(Payment $payment)
    {
        $invoiceNumber = $payment->invoice->invoice_number;
        $amount = (float) $payment->amount;

        DB::transaction(function () use ($payment) {
            $invoice = $payment->invoice;
            $payment->delete();
            $invoice->syncPaymentTotals();
        });

        ActivityLog::record('payment.deleted', 'Payment of Rs. '.number_format($amount)." deleted from {$invoiceNumber}");

        return back()->with('success', 'Payment entry delete ho gayi aur balance recalculate ho gaya.');
    }
}
