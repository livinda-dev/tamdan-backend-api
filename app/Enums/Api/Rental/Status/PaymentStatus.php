<?php

namespace App\Enums\Api\Rental\Status;

enum PaymentStatus: string
{
    // Payment Status
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';
    case CANCELED = 'cancelled';
    case PARTIALLY_REFUND = 'partially_refunded';
    case PROCESSING = 'processing';
}