<?php

namespace App\Http\Resources\Admin\V01\Owners;

use App\Http\Resources\Admin\V01\OwnerUsers\OwnerUserResource;
use App\Http\Resources\Admin\V01\Property\ListPropertyResource;
use App\Http\Resources\Admin\V01\Property\PropertyResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OwnerDetailResource extends JsonResource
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
            'owner_name' => $this->owner_name,
            'link' => $this->link,
            'code' => $this->code,
            'is_active' => $this->is_active,
            'primary_phone' => $this->primary_phone,
            'contact_phone1' => $this->contact_phone1,
            'contact_phone2' => $this->contact_phone2,
            'contact_phone3' => $this->contact_phone3,
            'address' => $this->address,
            'status' => $this->status,
            'telegram_chat' => $this->telegram_chat,
            'logo_path' => $this->logo_path ? asset($this->logo_path) : null,
            'owner_users' => OwnerUserResource::collection($this->owner_users),
            'properties' => PropertyResource::collection($this->properties),
            'created_at' => Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at' => Carbon::parse($this->updated_at)->format('d/m/Y'),
        ];
    }
}
