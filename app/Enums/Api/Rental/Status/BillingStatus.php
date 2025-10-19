<?php

namespace App\Enums\Api\Rental\Status;

enum BillingStatus: string
{
    // Billing Status
    case DRAFT = 'draft';
    case UNPAID = 'unpaid';
    case PAID = 'paid';
    case PARTIAL_PAID = 'partially_paid';
    case OVER_DUE = 'overdue';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
}