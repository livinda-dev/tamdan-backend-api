<?php

namespace App\Http\Resources\Admin\V01\Billing;

use App\Models\Currency;
use App\Models\Owner;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillingListResource extends JsonResource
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
            'owner'=>$this->rental->owner,
            'tenant_user_id'=>$this->tenant_user_id,
            'tenant'=>$this->tenant,
            'property_id'=>$this->property_id,
            'property'=>$this->property,
            'property_unit'=>$this->property_unit,
            'amount'=>$this->amount,
            'currency'=>Currency::query()->find($this->currency_id)->symbol,
            'billing_date'=>Carbon::parse($this->billing_date)->format('d/m/Y'),
            'due_date'=>Carbon::parse($this->due_date)->format('d/m/Y'),
            'no_format_due_date'=>$this->due_date,
            'status'=>$this->status,
            'items'=>$this->items,
            'invoice_number'=>$this->invoice_number,
            'created_at'=>Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at'=>Carbon::parse($this->updated_at)->format('d/m/Y'),
        ];
    }
}
