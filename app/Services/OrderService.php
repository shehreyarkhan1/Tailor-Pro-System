<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\StyleOption;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Order
    {
        $itemsTotal = collect($data['items'])->sum(fn (array $item) => $item['quantity'] * $item['unit_price']);

        $styleSelections = array_filter($data['style_selections'] ?? []);
        $styleExtraTotal = $styleSelections
            ? (float) StyleOption::whereIn('id', $styleSelections)->sum('extra_price')
            : 0.0;

        $discountType = $data['discount_type'] ?? 'fixed';
        $discountValue = (float) ($data['discount_value'] ?? 0);
        $taxPercent = (float) ($data['tax_percent'] ?? 0);
        $totals = Order::calculateTotals($itemsTotal + $styleExtraTotal, $discountType, $discountValue, $taxPercent);

        $order = DB::transaction(function () use ($data, $discountType, $discountValue, $taxPercent, $totals, $styleSelections): Order {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $data['customer_id'],
                'measurement_id' => $data['measurement_id'] ?? null,
                'assigned_staff_id' => $data['assigned_staff_id'] ?? null,
                'order_date' => $data['order_date'],
                'delivery_date' => $data['delivery_date'],
                'status' => 'pending',
                'priority' => $data['priority'],
                'subtotal' => $totals['subtotal'],
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount_amount' => $totals['discount_amount'],
                'tax_percent' => $taxPercent,
                'tax_amount' => $totals['tax_amount'],
                'total_amount' => $totals['total_amount'],
                'advance_paid' => $data['advance_paid'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $order->items()->create($item);
            }

            foreach ($styleSelections as $categoryId => $optionId) {
                $order->styleSelections()->create([
                    'style_category_id' => $categoryId,
                    'style_option_id' => $optionId,
                ]);
            }

            return $order;
        });

        ActivityLog::record('order.created', "Order {$order->order_number} created (Rs. ".number_format($order->total_amount).')', $order);

        return $order;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Order $order, array $data): Order
    {
        $itemsTotal = collect($data['items'])->sum(fn (array $item) => $item['quantity'] * $item['unit_price']);

        $styleSelections = array_filter($data['style_selections'] ?? []);
        $styleExtraTotal = $styleSelections
            ? (float) StyleOption::whereIn('id', $styleSelections)->sum('extra_price')
            : 0.0;

        $discountType = $data['discount_type'] ?? 'fixed';
        $discountValue = (float) ($data['discount_value'] ?? 0);
        $taxPercent = (float) ($data['tax_percent'] ?? 0);
        $totals = Order::calculateTotals($itemsTotal + $styleExtraTotal, $discountType, $discountValue, $taxPercent);

        DB::transaction(function () use ($order, $data, $discountType, $discountValue, $taxPercent, $totals, $styleSelections): void {
            $order->update([
                'customer_id' => $data['customer_id'],
                'measurement_id' => $data['measurement_id'] ?? null,
                'assigned_staff_id' => $data['assigned_staff_id'] ?? null,
                'order_date' => $data['order_date'],
                'delivery_date' => $data['delivery_date'],
                'priority' => $data['priority'],
                'subtotal' => $totals['subtotal'],
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount_amount' => $totals['discount_amount'],
                'tax_percent' => $taxPercent,
                'tax_amount' => $totals['tax_amount'],
                'total_amount' => $totals['total_amount'],
                'advance_paid' => $data['advance_paid'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->delete();
            foreach ($data['items'] as $item) {
                $order->items()->create($item);
            }

            $order->styleSelections()->delete();
            foreach ($styleSelections as $categoryId => $optionId) {
                $order->styleSelections()->create([
                    'style_category_id' => $categoryId,
                    'style_option_id' => $optionId,
                ]);
            }

            $this->syncLinkedInvoice($order, (float) $totals['total_amount']);
        });

        $order->refresh();
        ActivityLog::record('order.updated', "Order {$order->order_number} updated (Rs. ".number_format($order->total_amount).')', $order);

        return $order;
    }

    public function updateStatus(Order $order, string $newStatus): Order
    {
        $oldStatus = $order->status;
        $order->update(['status' => $newStatus]);

        ActivityLog::record(
            'order.status_changed',
            "Order {$order->order_number} status changed: ".ucfirst($oldStatus).' → '.ucfirst($newStatus),
            $order
        );

        return $order->fresh();
    }

    public function assignStaff(Order $order, ?int $staffId): Order
    {
        $order->update(['assigned_staff_id' => $staffId]);
        $order->load('assignedStaff');
        $staffName = $order->assignedStaff?->name ?? 'Unassigned';

        ActivityLog::record('order.staff_assigned', "Order {$order->order_number} assigned to {$staffName}", $order);

        return $order;
    }

    public function delete(Order $order): void
    {
        $orderNumber = $order->order_number;
        $order->delete();

        ActivityLog::record('order.deleted', "Order {$orderNumber} deleted");
    }

    private function syncLinkedInvoice(Order $order, float $newTotal): void
    {
        $invoice = $order->invoice;
        if (! $invoice) {
            return;
        }

        $invoice->update(['amount' => $newTotal]);

        if ($invoice->payments()->exists()) {
            $invoice->syncPaymentTotals();
        } else {
            $paidAmount = (float) $invoice->paid_amount;
            $status = $paidAmount >= $newTotal ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');
            $invoice->update(['status' => $status]);
        }
    }
}
