<?php

namespace App\Http\Resources\Admin\V01\Rental;

use App\Http\Resources\Admin\V01\Configurations\CurrencyResource;
use App\Http\Resources\Admin\V01\Configurations\StatusResource;
use App\Http\Resources\Admin\V01\Configurations\UnitResource;
use App\Http\Resources\Admin\V01\Contract\ContractDetailResource;
use App\Http\Resources\Admin\V01\Owners\OwnerResource;
use App\Http\Resources\Admin\V01\OwnerUsers\OwnerUserResource;
use App\Http\Resources\Admin\V01\Property\PropertyResource;
use App\Http\Resources\Admin\V01\PropertyUnits\PropertyUnitListResource;
use App\Http\Resources\Admin\V01\Tenants\TenantResource;
use App\Models\Currency;
use App\Models\Owner;
use App\Models\OwnerUser;
use App\Models\Property;
use App\Models\PropertyUnit;
use App\Models\Status;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentalResource extends JsonResource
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
            'owner'=>Owner::query()->find($this->owner_id),
            'owner_user'=>OwnerUser::query()->find($this->owner_user_id),
            'property'=>Property::query()->find($this->property_id),
            'property_unit' => PropertyUnit::query()->find($this->property_unit_id),
            'tenant_user' => TenantUser::query()->find($this->tenant_user_id),
            'tenant' => TenantResource::make(TenantUser::query()->find($this->tenant_user_id)),
            'unit'=> $this->unit_id,
            'status'=>Status::query()->find($this->status_id),
            'currency'=>Currency::query()->find($this->currency_id),
            'start_date' => $this->start_date == null ? null : Carbon::parse($this->start_date)->format('d/m/Y'),
            'end_date' => $this->end_date == null ? null : Carbon::parse($this->end_date)->format('d/m/Y'),
            'duration' => $this->duration,
            'deposit_amount' => $this->deposit_amount,
            'rent_amount' => $this->rent_amount,
            'billing_cycle'=>$this->billing_cycle,
            'remarks' => $this->remarks,
            'grace_period' => $this->grace_period,
            'late_fee' => $this->late_fee,
            'termination_reason' => $this->termination_reason,
            'termination_date' => $this->termination_date,
        ];
    }
}
