<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StyleOptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'style_category_id' => $this->style_category_id,
            'name' => $this->name,
            'code' => $this->code,
            'icon_url' => $this->iconUrl(),
            'swatch_color' => $this->swatch_color,
            'description' => $this->description,
            'extra_price' => (float) $this->extra_price,
            'sort_order' => (int) $this->sort_order,
            'is_active' => (bool) $this->is_active,
        ];
    }
}
