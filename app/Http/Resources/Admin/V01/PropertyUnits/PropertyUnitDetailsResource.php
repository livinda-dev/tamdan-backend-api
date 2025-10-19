<?php

namespace App\Http\Resources\Admin\V01\PropertyUnits;

use App\Http\Resources\Admin\V01\Asset\AssetImageResource;
use App\Http\Resources\Admin\V01\Property\PropertyResource;
use App\Http\Resources\Backend\V01\Property\PropertyAttributeValueDetailResource;
use App\Models\AssetImage;
use App\Models\Currency;
use App\Models\Status;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyUnitDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $images = AssetImage::query()->where('model_id',$this->id)->get();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'owner' => $this->owner,
            'property_type' => $this->property_type,
            'property'=>PropertyResource::make($this->property),
            'status' => Status::find($this->status_id),
            'price' => $this->price,
            'currency' => Currency::find($this->currency_id),
            'unit' => Unit::find($this->unit_id),
            'description' => $this->description,
            'images'=>AssetImageResource::collection($images),
            'property_type_attribute_values' => PropertyAttributeValueDetailResource::collection($this->property_type_attribute_values),
        ];
    }
}
