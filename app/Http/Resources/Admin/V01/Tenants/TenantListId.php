<?php

namespace App\Http\Resources\Admin\V01\Tenants;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantListId extends JsonResource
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
            'face_image' => asset($this->face_image),
            'gender' => $this->gender,
            'phone_number' => $this->phone_number,
        ];
    }
}
