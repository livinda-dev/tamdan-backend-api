<?php

namespace App\Enums\Api\Rental\ItemType;

enum BillingItem: string
{
    // Billing Item Name
    case RENT = 'rent';
    case SERVICE_FEE = 'service_fee';
    case DEPOSIT = 'deposit';
    case UTILITY_FEE = 'utility_fee';
    case OTHER = 'other';
}