<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeasurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'garment_type' => ['required', 'in:shalwar_qameez,kurta_pajama,waistcoat,coat_pant,kids_wear,other'],
            'length' => ['nullable', 'numeric'],
            'chest' => ['nullable', 'numeric'],
            'waist' => ['nullable', 'numeric'],
            'hips' => ['nullable', 'numeric'],
            'shoulder' => ['nullable', 'numeric'],
            'sleeve_length' => ['nullable', 'numeric'],
            'collar' => ['nullable', 'numeric'],
            'armhole' => ['nullable', 'numeric'],
            'bicep' => ['nullable', 'numeric'],
            'shalwar_length' => ['nullable', 'numeric'],
            'paincha' => ['nullable', 'numeric'],
            'style_notes' => ['nullable', 'string'],
        ];
    }
}
