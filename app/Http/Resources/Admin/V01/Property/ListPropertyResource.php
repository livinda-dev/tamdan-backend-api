<?php

namespace App\Http\Resources\Admin\V01\Property;

use App\Http\Resources\Admin\V01\Owners\OwnerResource;
use App\Models\Currency;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed owner
 * @property mixed asset_id
 * @property mixed type
 * @property mixed unit
 * @property mixed currency
 * @property mixed address
 * @property mixed price
 * @property mixed accuracy
 * @property mixed id
 * @property mixed name
 *
 */
class ListPropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $ownerId = $this->owner->id;
        return [
            'id' => $this->id,
            'name' => $this->name,
            'owner' => Owner::query()->find($ownerId)->name,
            'asset_id' => $this->asset_id,
            'type' => $this->type,
            'unit' => $this->unit,

            'currency_id' => $this->currency_id,
            'currency' => Currency::find($this->currency_id),
            'address' => $this->address,
            'price' => $this->price,
            'accuracy' => $this->accuracy,
        ];
    }
}
