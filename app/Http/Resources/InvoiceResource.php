<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'order_id' => $this->order_id,
            'amount' => (float) $this->amount,
            'paid_amount' => (float) $this->paid_amount,
            'balance_due' => $this->balanceDue(),
            'status' => $this->status,
            'issue_date' => $this->issue_date?->toDateString(),
            'order' => new OrderResource($this->whenLoaded('order')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
