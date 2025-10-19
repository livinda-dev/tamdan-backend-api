<?php

namespace App\Http\Resources\Admin\V01\Owners;

use App\Http\Resources\Admin\V01\OwnerUsers\OwnerUserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $id
 * @property mixed $name
 * @property mixed $owner_name
 * @property mixed $link
 * @property mixed $code
 * @property mixed $is_active
 * @property mixed $primary_phone
 * @property mixed $contact_phone1
 * @property mixed $contact_phone2
 * @property mixed $contact_phone3
 * @property mixed $address
 * @property mixed $status
 * @property mixed $telegram_chat
 * @property mixed $logo_path
 */
class OwnerResource extends JsonResource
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
        ];
    }
}
