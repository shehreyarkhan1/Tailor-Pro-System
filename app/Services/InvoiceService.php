<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createForOrder(Order $order, array $data, ?int $userId = null): Invoice
    {
        $amount = (float) $data['amount'];
        $paidAmount = (float) $data['paid_amount'];

        $status = 'unpaid';
        if ($paidAmount >= $amount && $amount > 0) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'partial';
        }

        $invoice = DB::transaction(function () use ($order, $data, $amount, $paidAmount, $status, $userId): Invoice {
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'order_id' => $order->id,
                'amount' => $amount,
                'paid_amount' => $paidAmount,
                'status' => $status,
                'issue_date' => $data['issue_date'],
            ]);

            if ($paidAmount > 0) {
                $invoice->payments()->create([
                    'received_by' => $userId,
                    'amount' => $paidAmount,
                    'payment_method' => $data['payment_method'] ?? 'cash',
                    'payment_date' => $data['issue_date'],
                    'notes' => 'Initial payment at invoice creation',
                ]);
            }

            return $invoice;
        });

        ActivityLog::record(
            'invoice.created',
            "Invoice {$invoice->invoice_number} created for {$order->order_number} (Rs. ".number_format($invoice->amount).')',
            $invoice
        );

        return $invoice;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordPayment(Invoice $invoice, array $data, ?int $userId = null): Payment
    {
        $payment = DB::transaction(function () use ($invoice, $data, $userId): Payment {
            $payment = $invoice->payments()->create([
                'received_by' => $userId,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'reference' => $data['reference'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $invoice->syncPaymentTotals();

            return $payment;
        });

        ActivityLog::record(
            'payment.recorded',
            'Payment of Rs. '.number_format((float) $data['amount'])." ({$data['payment_method']}) recorded for {$invoice->invoice_number}",
            $invoice
        );

        return $payment;
    }

    public function deletePayment(Payment $payment): void
    {
        $invoiceNumber = $payment->invoice->invoice_number;
        $amount = (float) $payment->amount;

        DB::transaction(function () use ($payment): void {
            $invoice = $payment->invoice;
            $payment->delete();
            $invoice->syncPaymentTotals();
        });

        ActivityLog::record('payment.deleted', 'Payment of Rs. '.number_format($amount)." deleted from {$invoiceNumber}");
    }
}
