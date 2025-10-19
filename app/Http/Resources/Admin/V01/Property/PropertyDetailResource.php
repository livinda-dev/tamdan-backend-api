<?php

namespace App\Http\Resources\Admin\V01\Property;

use App\Http\Resources\Admin\V01\Asset\AssetDetailResource;
use App\Http\Resources\Admin\V01\Asset\AssetImageResource;
use App\Http\Resources\Admin\V01\Configurations\PropertyTypeAttributeResource;
use App\Http\Resources\Admin\V01\Owners\OwnerResource;
use App\Http\Resources\Backend\V01\Property\PropertyAttributeValueDetailResource;
use App\Http\Resources\Backend\V01\Setting\AttributeResource;
use App\Http\Resources\Owner\V01\PropertyUnit\PropertyUnitDetailResource;
use App\Models\AssetImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyDetailResource extends JsonResource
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
            'building_name' => $this->name,
            'owner' => OwnerResource::make($this->owner),
            'asset'=>AssetDetailResource::make($this->asset),
            'asset_id' => $this->asset_id,
            'type' => $this->type,
            'property_type_id' => $this->property_type_id,
            'unit' => $this->unit,
            'unit_id' => $this->unit_id,
            'latitude'=>$this->latitude,
            'longitude'=>$this->longitude,
            'currency' => $this->currency,
            'currency_id'=>$this->currency_id,
            'address' => $this->address,
            'price' => $this->price,
            'accuracy' => $this->accuracy,
            'images' =>AssetImageResource::collection($images),

            'property_type_attribute_values' => PropertyAttributeValueDetailResource::collection($this->property_type_attribute_values),
            'property_units' => $this->property_units,
            'description' => $this->description,
        ];
    }
}
