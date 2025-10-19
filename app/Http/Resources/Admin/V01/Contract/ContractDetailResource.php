<?php

namespace App\Http\Resources\Admin\V01\Contract;

use App\Models\Rental;
use App\Models\RentalBilling;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractDetailResource extends JsonResource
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
            'owner'=>$this->owner,
            'owner_user'=>$this->owner_user,
            'asset'=>$this->asset,
            'property_unit'=>$this->property_unit,
            'property'=>$this->property,
            'property_type'=>$this->property->property_type->name,
            'tenant_user'=>$this->tenant_user,
            'unit'=>$this->rental_unit,
            'status'=>$this->rental_status,
            'status_id'=>$this->status_id,
            'currency_id'=>$this->currency_id,
            'currency'=>$this->currency,
            'start_date'=>$this->start_date,
            'format_start_date'=>Carbon::parse($this->start_date)->format('d/m/Y'),
            'end_date'=>$this->end_date,
            'format_end_date'=>Carbon::parse($this->end_date)->format('d/m/Y'),
            'duration'=>$this->duration,
            'deposit_amount'=>$this->deposit_amount,
            'rent_amount'=>$this->rent_amount,
            'billing_cycle'=>$this->billing_cycle,
            'remark'=>$this->remark,
            'created_at'=>Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at'=>Carbon::parse($this->updated_at)->format('d/m/Y'),
            'billings'=>RentalBilling::query()->where('rental_id',$this->id)->get(),

        ];
    }
}
