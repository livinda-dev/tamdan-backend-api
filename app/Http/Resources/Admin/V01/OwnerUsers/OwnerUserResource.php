<?php

namespace App\Http\Resources\Admin\V01\OwnerUsers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $id
 * @property mixed $owner_id
 * @property mixed $first_name
 * @property mixed $last_name
 * @property mixed $email
 * @property mixed $phone_number
 * @property mixed $is_active
 * @property mixed $is_superuser
 * @property mixed $profile_path
 * @property mixed $gender
 * @property mixed $address
 */
class OwnerUserResource extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'is_active' => $this->is_active,
            'is_superuser' => $this->is_superuser,
            'profile_path' => $this->profile_path ? asset($this->profile_path) : null,
            'gender' => $this->gender,
            'address' => $this->address,
        ];
    }
}
