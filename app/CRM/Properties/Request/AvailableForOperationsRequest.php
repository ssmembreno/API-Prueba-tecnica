<?php

namespace App\CRM\Properties\Request;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AvailableForOperationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_type_id' => ['nullable', 'integer'],
            'office_id' => ['nullable', 'integer'],
            'zone_type' => ['nullable', 'string', 'in:neighborhood,district,municipality,region,location'],
            'zone_id'   => ['nullable', 'required_with:zone_type', 'integer'],
            'operation_type' => ['nullable', 'string', 'in:sale,rent'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'], Rule::when(request()->filled('min_price'),['gte:min_price']),
            'min_surface_m2' => ['nullable', 'integer', 'min:0'],
            'max_surface_m2' => ['nullable', 'integer', 'min:0'], Rule::when(request()->filled('min_surface_m2'),['gte:min_surface_m2']),
            'search' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'zone_id.required_with' => 'zone_id es obligatorio cuando se usa zone_type',
            'operation_type.in' => 'operation_type debe ser sale o rent',
        ];
    }
}
