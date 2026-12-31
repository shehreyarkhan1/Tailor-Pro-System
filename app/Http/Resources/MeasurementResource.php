<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeasurementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'garment_type' => $this->garment_type,
            'length' => $this->length !== null ? (float) $this->length : null,
            'chest' => $this->chest !== null ? (float) $this->chest : null,
            'waist' => $this->waist !== null ? (float) $this->waist : null,
            'hips' => $this->hips !== null ? (float) $this->hips : null,
            'shoulder' => $this->shoulder !== null ? (float) $this->shoulder : null,
            'sleeve_length' => $this->sleeve_length !== null ? (float) $this->sleeve_length : null,
            'collar' => $this->collar !== null ? (float) $this->collar : null,
            'armhole' => $this->armhole !== null ? (float) $this->armhole : null,
            'bicep' => $this->bicep !== null ? (float) $this->bicep : null,
            'shalwar_length' => $this->shalwar_length !== null ? (float) $this->shalwar_length : null,
            'paincha' => $this->paincha !== null ? (float) $this->paincha : null,
            'style_notes' => $this->style_notes,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
