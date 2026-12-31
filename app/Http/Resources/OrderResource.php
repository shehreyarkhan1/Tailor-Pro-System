<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'tracking_url' => $this->trackingUrl(),
            'customer_id' => $this->customer_id,
            'measurement_id' => $this->measurement_id,
            'assigned_staff_id' => $this->assigned_staff_id,
            'order_date' => $this->order_date?->toDateString(),
            'delivery_date' => $this->delivery_date?->toDateString(),
            'status' => $this->status,
            'priority' => $this->priority,
            'subtotal' => (float) $this->subtotal,
            'discount_type' => $this->discount_type,
            'discount_value' => (float) $this->discount_value,
            'discount_amount' => (float) $this->discount_amount,
            'tax_percent' => (float) $this->tax_percent,
            'tax_amount' => (float) $this->tax_amount,
            'total_amount' => (float) $this->total_amount,
            'advance_paid' => (float) $this->advance_paid,
            'remaining_amount' => $this->remainingAmount(),
            'notes' => $this->notes,
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'measurement' => new MeasurementResource($this->whenLoaded('measurement')),
            'assigned_staff' => new StaffResource($this->whenLoaded('assignedStaff')),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'style_selections' => $this->whenLoaded('styleSelections', fn () => $this->styleSelections->map(fn ($sel) => [
                'category_id' => $sel->style_category_id,
                'category_name' => $sel->category?->name,
                'option' => new StyleOptionResource($sel->option),
            ])),
            'invoice' => new InvoiceResource($this->whenLoaded('invoice')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
