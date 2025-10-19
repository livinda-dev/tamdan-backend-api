<?php

namespace App\Http\Resources\Admin\V01\Invoice;

use App\Http\Resources\Admin\V01\Owners\OwnerResource;
use App\Http\Resources\Owner\V01\Invoice\InvoiceItemResource;
use App\Models\Owner;
use App\Models\Property;
use App\Models\PropertyUnit;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResourceList extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $ownerName = Owner::find($this->rental->owner_id)->name;
        return [
            'id' => $this->id,
            'invoice_number'=> $this->invoice_number,
            'rental'=> $this->rental,
            'property'=>Property::find($this->rental->property_id),
            'property_unit'=>PropertyUnit::find($this->rental->property_unit_id),
            'tenant_user_id'=> $this->tenant_user_id,
            'tenant'=>$this->tenant,
            'owner'=>$ownerName,
            'rental_billing_id'=> $this->rental_billing_id,
            'issue_date'=> Carbon::create($this->issue_date)->format('d/m/Y'),
            'due_date'=> $this->due_date == null ? null : Carbon::parse($this->due_date)->format('d/m/Y'),
            'no_format_due_date'=> $this->due_date,
            'period_start_date'=> $this->period_start_date == null ? null : Carbon::parse($this->period_start_date)->format('d/m/Y'),
            'period_end_date'=> $this->period_end_date == null ? null : Carbon::parse($this->period_end_date)->format('d/m/Y'),
            'amount'=> $this->amount,
            'currency'=>$this->invoice_currency,
            'tax_amount'=> $this->tax_amount,
            'total_amount'=> $this->total_amount,
            'description'=> $this->description,
            'status'=> $this->status,
            'paid_date'=> $this->paid_date == null ? null : Carbon::parse($this->paid_date)->format('d/m/Y'),
            'billing_period'=> $this->billing_period,
            'items' => InvoiceItemResource::collection($this->items),
            'created_at'=> Carbon::parse($this->created_at)->format('d/m/Y'),
            'updated_at'=> Carbon::parse($this->updated_at)->format('d/m/Y'),
        ];
    }
}
