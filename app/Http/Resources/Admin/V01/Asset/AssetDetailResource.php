<?php

namespace App\Http\Resources\Admin\V01\Asset;

use App\Http\Resources\Admin\V01\Configurations\CurrencyResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetDetailResource extends JsonResource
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
            'owner_id' => $this->owner_id,
            'asset_type_id' => $this->asset_type_id,
            'unit_id' => $this->unit_id,
            'currency' => $this->currency,
            'name'=>$this->name,
            'price'=>$this->price,
            'type'=>$this->type,
            'asset_availability'=>$this->asset_availability,
            'created_at'=>Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at'=>Carbon::parse($this->updated_at)->format('d/m/Y'),
        ];
    }
}
