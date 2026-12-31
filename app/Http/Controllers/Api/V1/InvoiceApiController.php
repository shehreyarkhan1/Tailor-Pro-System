<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\RecordPaymentRequest;
use App\Http\Requests\Invoice\StoreInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvoiceApiController extends Controller
{
    public function __construct(public InvoiceService $invoiceService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $invoices = Invoice::with('order.customer')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($query) use ($search) {
                    $query->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")));
                });
            })
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return InvoiceResource::collection($invoices);
    }

    public function store(StoreInvoiceRequest $request, Order $order): JsonResponse
    {
        if ($order->invoice) {
            return response()->json([
                'message' => 'Invoice already exists for this order.',
                'data' => new InvoiceResource($order->invoice),
            ], 409);
        }

        $invoice = $this->invoiceService->createForOrder($order, $request->validated(), $request->user()?->id);
        $invoice->load('payments');

        return (new InvoiceResource($invoice))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Invoice $invoice): InvoiceResource
    {
        $invoice->load('order.customer', 'order.items', 'payments.receiver');

        return new InvoiceResource($invoice);
    }

    public function recordPayment(RecordPaymentRequest $request, Invoice $invoice): JsonResponse
    {
        $validated = $request->validated();
        $balanceDue = $invoice->balanceDue();

        if ((float) $validated['amount'] > $balanceDue) {
            return response()->json([
                'message' => 'Payment amount cannot exceed remaining balance.',
                'balance_due' => $balanceDue,
            ], 422);
        }

        $payment = $this->invoiceService->recordPayment($invoice, $validated, $request->user()?->id);

        return response()->json([
            'message' => 'Payment recorded successfully.',
            'payment' => new PaymentResource($payment),
            'invoice' => new InvoiceResource($invoice->fresh()),
        ], 201);
    }

    public function destroyPayment(Payment $payment): JsonResponse
    {
        $this->invoiceService->deletePayment($payment);

        return response()->json(['message' => 'Payment deleted successfully.']);
    }
}
