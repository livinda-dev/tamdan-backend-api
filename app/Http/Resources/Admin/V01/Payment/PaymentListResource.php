<?php

namespace App\Http\Resources\Admin\V01\Payment;

use App\Models\OwnerUser;
use App\Models\Rental;
use App\Models\RentalInvoice;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentListResource extends JsonResource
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
            'receipt_number'=>$this->receipt_number,
            'invoice_id'=>$this->rental_invoice_id,
            'invoice_number'=>RentalInvoice::query()->find($this->rental_invoice_id)->invoice_number,
            'tenant_id'=>$this->tenant_user_id,
            'currency'=>Rental::query()->find(RentalInvoice::query()->find($this->rental_invoice_id)->rental_id)->rental_currency,
            'tenant_name'=>TenantUser::query()->find($this->tenant_user_id)->name??null,
            'received_by'=>$this->received_by,
            'owner_user_name'=>OwnerUser::query()->find($this->received_by)->first_name . ' ' . OwnerUser::query()->find($this->received_by)->last_name,
            'amount'=>$this->amount,
            'payment_method'=>$this->payment_method,
            'payment_date'=>$this->payment_date == null ? null : Carbon::parse($this->payment_date)->format('d/m/Y'),
            'reference_number'=>$this->reference_number,
            'notes'=>$this->notes,
            'status'=>$this->status,
        ];
    }
}
