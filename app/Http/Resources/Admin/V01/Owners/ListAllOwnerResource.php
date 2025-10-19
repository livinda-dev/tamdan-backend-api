<?php

namespace App\Http\Resources\Admin\V01\Owners;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListAllOwnerResource extends JsonResource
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
            'logo_path' => asset($this->logo_path),
            'primary_phone' => $this->primary_phone,
            'name' => $this->name,
        ];
    }
}
