<?php

namespace App\Http\Resources\Admin\V01\PropertyUnits;

use App\Models\PropertyTypeAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyUnitAttribute extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_unit_id' => $this->property_unit_id,
            'property_type_attribute' => PropertyTypeAttribute::find($this->property_type_attribute_id),
            'value' => $this->value,
        ];
    }
}
