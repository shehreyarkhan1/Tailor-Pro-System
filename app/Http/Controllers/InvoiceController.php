<?php

namespace App\Http\Controllers;

use App\Http\Requests\Invoice\RecordPaymentRequest;
use App\Http\Requests\Invoice\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(public InvoiceService $invoiceService) {}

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

    public function store(StoreInvoiceRequest $request, Order $order)
    {
        if ($order->invoice) {
            return redirect()->route('invoices.show', $order->invoice)
                ->with('success', 'Is order ka invoice pehle se bana hua hai.');
        }

        $invoice = $this->invoiceService->createForOrder($order, $request->validated(), $request->user()?->id);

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

    public function recordPayment(RecordPaymentRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();
        $balanceDue = $invoice->balanceDue();

        if ((float) $validated['amount'] > $balanceDue) {
            return back()->withErrors([
                'amount' => 'Payment amount remaining balance (Rs. '.number_format($balanceDue, 2).') se zyada nahi ho sakti.',
            ])->withInput();
        }

        $this->invoiceService->recordPayment($invoice, $validated, $request->user()?->id);

        return back()->with('success', 'Payment recorded successfully');
    }

    public function destroyPayment(Payment $payment)
    {
        $this->invoiceService->deletePayment($payment);

        return back()->with('success', 'Payment entry delete ho gayi aur balance recalculate ho gaya.');
    }
}
