<?php

namespace App\Http\Resources\Backend\V01\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class OwnerUserRegisterResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->first_name . ' ' . $this->last_name,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'gender' => $this->gender,
            'address' => $this->address,
            'image_path' => !empty($this->image_path) ? asset($this->image_path) : null,
        ];
    }
}
