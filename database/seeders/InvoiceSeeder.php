<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = Order::doesntHave('invoice')->orderBy('id')->get();

        foreach ($orders as $i => $order) {
            if ($order->status === 'delivered') {
                $paidAmount = (float) $order->total_amount;
                $status = 'paid';
                $issueDate = now()->subDays(max(0, 6 - ($i % 6)))->toDateString();
            } elseif ($order->status === 'ready') {
                $paidAmount = (float) $order->advance_paid;
                $status = $paidAmount >= (float) $order->total_amount ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');
                $issueDate = now()->subDays($i % 4)->toDateString();
            } elseif ($order->status === 'pending') {
                $paidAmount = 0;
                $status = 'unpaid';
                $issueDate = now()->toDateString();
            } else {
                continue;
            }

            Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'paid_amount' => $paidAmount,
                'status' => $status,
                'issue_date' => $issueDate,
            ]);
        }
    }
}
