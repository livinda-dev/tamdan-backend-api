<?php

namespace App\Http\Resources\Admin\V01\Payment;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentHistoryResource extends JsonResource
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
            'tenant' => $this->tenant,
            'rental'=>$this->rental,
            'invoice'=>$this->invoice,
            'payment'=>$this->payment,
            'transaction_date'=>$this->transaction_date == null ? null : Carbon::parse($this->transaction_date)->format('d/m/Y'),
            'transaction_type'=>$this->transaction_type,
            'debit'=>$this->debit,
            'credit'=>$this->credit,
            'balance'=>$this->balance,
            'description'=>$this->description,
            'created_at'=>Carbon::parse($this->created_at)->format('d-m-Y'),
            'updated_at'=>Carbon::parse($this->updated_at)->format('d-m-Y'),

        ];
    }
}
