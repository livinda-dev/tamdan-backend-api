<?php

namespace App\Http\Resources\Admin\V01\PropertyUnits;

use App\Http\Resources\Admin\V01\Property\PropertyResource;
use App\Models\Property;
use App\Models\PropertyTypeAttributeValue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Currency;

class PropertyUnitListResource extends JsonResource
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
            'owner' => $this->owner,
            'property_type' => $this->property_type,
            'property'=>PropertyResource::make($this->property),
            'status' => $this->room_status,
            'price' => $this->price,
            'currency_id' => $this->currency_id,
            'symbol' =>Currency::find($this->currency_id)->symbol,
        ];
    }
}
