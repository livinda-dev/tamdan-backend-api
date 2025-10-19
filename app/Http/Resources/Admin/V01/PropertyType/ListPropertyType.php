<?php

namespace App\Http\Resources\Admin\V01\PropertyType;

use App\Http\Resources\Admin\V01\PropertyTypeChild\PropertyTypeChildResource;
use App\Models\PropertyTypeAttribute;
use App\Models\PropertyTypeChild;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed id
 * @property mixed name
 */

class ListPropertyType extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $property_child = PropertyTypeChild::query()->where('parent_id', $this->id)->get();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'alias' => $this->alias,
            'is_parent' => $this->is_parent,
            'property_type_attributes' => PropertyTypeAttribute::query()->where('property_type_id', $this->id)->get(),
            'property_units' => !$this->is_parent ?null:PropertyTypeChildResource::collection($property_child),
        ];
    }
}
