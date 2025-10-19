<?php

namespace App\Console\Commands;

use App\Enums\Api\Rental\ItemType\BillingItem;
use App\Enums\Api\Rental\Status\BillingStatus;
use App\Models\Rental;
use App\Models\RentalBilling;
use App\Models\RentalBillingItem;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ScheduleAutoGenerateBillingFromContract extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:schedule-auto-generate-billing-from-contract';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $contracts = $this->getListContracts();
        foreach ($contracts as $contract) {
            $billing = RentalBilling::create([
                'tenant_user_id' => $contract->tenant_user_id,
                'rental_id' => $contract->id,
                'property_id' => $contract->property_id,
                'property_unit_id' => $contract->property_unit_id,
                'unit_id' => $contract->unit_id,
                'currency_id' => $contract->currency_id,
                'amount' => 0,
                'billing_cycle' => $contract->billing_cycle,
                'billing_date' => Carbon::now()->format('Y-m-d'),
                'due_date' => Carbon::now()->addDays(config('rental.billing.due_date'))->format('Y-m-d'),
                'status' => BillingStatus::DRAFT->value,
                'created_by' => null,
            ]);
            $propertyUnit = $contract->property_unit;

            RentalBillingItem::create([
                'rental_billing_id' => $billing->id,
                'item_name' => 'Rent Amount',
                'unit_price' => $propertyUnit->price,
                'quantity' => 1,
                'total_amount' => $propertyUnit->price,
                'item_type' => BillingItem::RENT,
            ]);
        }
    }

    private function getListContracts()
    {
        return Rental::query()
            ->where('status', 'active')
            ->get();
    }
}
