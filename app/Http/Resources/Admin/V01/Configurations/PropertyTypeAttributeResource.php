<?php

namespace App\Http\Resources\Admin\V01\Configurations;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyTypeAttributeResource extends JsonResource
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
            'property_type_id' => $this->property_type_id,
            'property_type'=>$this->property_type,
            'name' => $this->name,
            'group' => $this->group,
            'is_enabled' => $this->is_enabled,
        ];
    }
}
