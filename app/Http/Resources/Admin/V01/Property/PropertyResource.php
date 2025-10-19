<?php

namespace App\Http\Resources\Admin\V01\Property;

use App\Http\Resources\Admin\V01\Owners\OwnerResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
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
            'name' => $this->name,
            'owner_id' => $this->owner_id,
            'owner' => $this->owner->name,
            'asset_id' => $this->asset_id,
            'type' => $this->type,
            'unit' => $this->unit,
            'currency' => $this->currency,
            'address' => $this->address,
            'price' => $this->price,
            'accuracy' => $this->accuracy,
        ];
    }
}
