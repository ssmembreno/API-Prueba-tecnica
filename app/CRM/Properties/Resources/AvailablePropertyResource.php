<?php

namespace App\CRM\Properties\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AvailablePropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $operationType = $request->query('operation_type');

        if ($operationType === 'sale') {
            $price = $this->sell_price;
            $resolvedOperationType = 'sale';
        } elseif ($operationType === 'rent') {
            $price = $this->rental_price;
            $resolvedOperationType = 'rent';
        } else {
            if ($this->is_sell && !is_null($this->sell_price)) {
                $price = $this->sell_price;
                $resolvedOperationType = 'sale';
            } elseif ($this->is_rent && !is_null($this->rental_price)) {
                $price = $this->rental_price;
                $resolvedOperationType = 'rent';
            } else {
                $price = null;
                $resolvedOperationType = null;
            }
        }

        $addressParts = array_filter([
            $this->street,
            $this->number,
            $this->zip_code,
        ]);

        // devolvemos los datos con el formato indicado
        return [
            'id' => $this->ulid,
            'intern_reference' => $this->intern_reference,
            'title' => $this->title,
            'address' => implode(' ', $addressParts),
            'property_type' => [
                'id' => $this->property_type_id,
                'name' => optional($this->propertyType)->name,
            ],
            'zone' => [
                'type' => $this->zone_type,
                'id' => $this->zone_id,
                'name' => optional($this->zone)->name,
            ],
            'surface_m2' => (int) $this->built_m2,
            'price' => $price !== null ? (float) $price : null,

            'operation_type' => $resolvedOperationType,
            'is_sell' => (bool) $this->is_sell,
            'is_rent' => (bool) $this->is_rent,
            'office' => [
                'id' => $this->office_id,
                'name' => optional($this->office)->name,
            ],
            'main_agent' => [
                'id' => $this->user_id,
                'name' => optional($this->mainAgent)->name,
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
