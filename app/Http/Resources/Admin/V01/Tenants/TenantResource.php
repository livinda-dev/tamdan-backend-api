<?php

namespace App\Http\Resources\Admin\V01\Tenants;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantResource extends JsonResource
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
            'owner' => $this->owner,
            'name' => $this->name,
            'gender' => $this->gender,
            'phone_number' => $this->phone_number,
            'id_number' => $this->id_number,
            'birthday' => Carbon::parse($this->birthday)->format('d/m/Y'),
            'no_format_birthday' => $this->birthday,
            'occupation' => $this->occupation,
            'address' => $this->address,
            'place_of_birth' => $this->place_of_birth,
            'emergency_phone_number' => $this->emergency_phone_number,
            'telegram_chat'=>$this->telegram_chat,
            'identify_image'=>asset($this->identify_image),
            'face_image'=>asset($this->face_image),
            'created_at' => Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at' => Carbon::parse($this->updated_at)->format('d/m/Y'),



        ];
    }
}
