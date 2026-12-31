<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function customers(): StreamedResponse
    {
        $filename = 'customers-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Code', 'Name', 'Phone', 'WhatsApp', 'Gender', 'City', 'VIP', 'Orders Count', 'Created At']);

            Customer::withCount('orders')->orderBy('id')->chunk(200, function ($customers) use ($handle): void {
                foreach ($customers as $customer) {
                    fputcsv($handle, [
                        $customer->customer_code,
                        $customer->name,
                        $customer->phone,
                        $customer->whatsapp,
                        $customer->gender,
                        $customer->city,
                        $customer->is_vip ? 'Yes' : 'No',
                        $customer->orders_count,
                        $customer->created_at?->format('Y-m-d'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function orders(Request $request): StreamedResponse
    {
        $filename = 'orders-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($request): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order #', 'Customer', 'Phone', 'Karigar', 'Order Date', 'Delivery Date', 'Status', 'Priority', 'Subtotal', 'Discount', 'Tax', 'Total', 'Advance Paid']);

            Order::with(['customer', 'assignedStaff'])
                ->when($request->status, fn ($q) => $q->where('status', $request->status))
                ->orderByDesc('id')
                ->chunk(200, function ($orders) use ($handle): void {
                    foreach ($orders as $order) {
                        fputcsv($handle, [
                            $order->order_number,
                            $order->customer?->name,
                            $order->customer?->phone,
                            $order->assignedStaff?->name,
                            $order->order_date?->format('Y-m-d'),
                            $order->delivery_date?->format('Y-m-d'),
                            $order->status,
                            $order->priority,
                            $order->subtotal,
                            $order->discount_amount,
                            $order->tax_amount,
                            $order->total_amount,
                            $order->advance_paid,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function invoices(Request $request): StreamedResponse
    {
        $filename = 'invoices-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($request): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Invoice #', 'Order #', 'Customer', 'Issue Date', 'Status', 'Amount', 'Paid', 'Balance Due']);

            Invoice::with('order.customer')
                ->when($request->status, fn ($q) => $q->where('status', $request->status))
                ->orderByDesc('id')
                ->chunk(200, function ($invoices) use ($handle): void {
                    foreach ($invoices as $invoice) {
                        fputcsv($handle, [
                            $invoice->invoice_number,
                            $invoice->order?->order_number,
                            $invoice->order?->customer?->name,
                            $invoice->issue_date?->format('Y-m-d'),
                            $invoice->status,
                            $invoice->amount,
                            $invoice->paid_amount,
                            $invoice->balanceDue(),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
