<?php

namespace App\Http\Resources\Admin\V01\Billing;

use App\Models\Owner;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillingResource extends JsonResource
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
            'rental'=>$this->rental,
            'owner'=>Owner::query()->find($this->rental->owner_id),
            'tenant'=>$this->tenant,
            'property'=>$this->property,
            'property_unit'=>$this->property_unit,
            'unit_id'=>$this->unit_id,
            'currency_id'=>$this->currency_id,
            'amount'=>$this->amount,
            'billing_cycle'=>$this->billing_cycle,
            'billing_date'=>$this->billing_date == null ? null :Carbon::parse($this->billing_date)->format('d/m/Y'),
            'due_date'=>$this->due_date == null ? null :Carbon::parse($this->due_date)->format('d/m/Y'),
            'no_format_due_date'=>$this->due_date,
            'status'=>$this->status,
            'remark'=>$this->remark,
            'invoice_number'=>$this->invoice_number,
            'payment_method'=>$this->payment_method,
            'payment_status'=>$this->payment_status,
            'created_by'=>$this->created_by,
            'updated_by'=>$this->updated_by,
            'items'=>$this->items,
            'created_at'=>Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at'=>Carbon::parse($this->updated_at)->format('d/m/Y'),
        ];
    }
}
