<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_id' => $this->invoice_id,
            'amount' => (float) $this->amount,
            'payment_method' => $this->payment_method,
            'method_label' => $this->methodLabel(),
            'payment_date' => $this->payment_date?->toDateString(),
            'reference' => $this->reference,
            'notes' => $this->notes,
            'received_by' => $this->whenLoaded('receiver', fn () => $this->receiver?->name),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
