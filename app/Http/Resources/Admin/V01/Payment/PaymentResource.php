<?php

namespace App\Http\Resources\Admin\V01\Payment;

use App\Models\OwnerUser;
use App\Models\Rental;
use App\Models\RentalInvoice;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $invoice=RentalInvoice::query()->find($this->rental_invoice_id);
        $rental=Rental::query()->find($invoice->rental_id);
        return [
            'id' => $this->id,
            'receipt_number'=>$this->receipt_number,
            'invoice'=>$invoice,
            'tenant'=>$this->tenant,
            'received_by'=>OwnerUser::query()->find($this->received_by),
            'amount'=>$this->amount,
            'payment_method'=>$this->payment_method,
            'payment_date'=>$this->payment_date == null ? null : Carbon::parse($this->payment_date)->format('d/m/Y'),
            'reference_number'=>$this->reference_number,
            'notes'=>$this->notes,
            'status'=>$this->status,
            'currency'=>$rental->currency,

        ];
    }
}
