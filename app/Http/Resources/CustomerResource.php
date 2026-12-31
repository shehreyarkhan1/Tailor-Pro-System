<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_code' => $this->customer_code,
            'name' => $this->name,
            'phone' => $this->phone,
            'whatsapp' => $this->whatsapp,
            'whatsapp_url' => $this->whatsappUrl(),
            'address' => $this->address,
            'gender' => $this->gender,
            'city' => $this->city,
            'notes' => $this->notes,
            'is_vip' => (bool) $this->is_vip,
            'orders_count' => $this->whenCounted('orders'),
            'measurements' => MeasurementResource::collection($this->whenLoaded('measurements')),
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
