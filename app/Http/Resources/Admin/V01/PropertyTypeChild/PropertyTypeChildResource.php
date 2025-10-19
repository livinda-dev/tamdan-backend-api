<?php

namespace App\Http\Resources\Admin\V01\PropertyTypeChild;

use App\Models\PropertyType;
use App\Models\PropertyTypeAttribute;
use App\Models\PropertyUnit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyTypeChildResource extends JsonResource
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
            'child'=>PropertyType::query()->find($this->child_id),
            'property_type_attribute'=>PropertyTypeAttribute::query()->where('property_type_id',PropertyType::query()->find($this->child_id)->id)->get(),
        ];
    }
}
