<?php

namespace App\Enums\Api\Rental\Status;

enum InvoiceStatus: string
{
    // Invoice Status
    case DRAFT = 'draft';
    case UNPAID = 'unpaid';
    case PAID = 'paid';
    case PARTIAL_PAID = 'partially_paid';
    case OVER_DUE = 'overdue';
    case CANCELLED = 'cancelled';
    case REFUND = 'refunded';
    case PENDING = 'pending';

    const LIST_INVOICE_STATUSES = [
        self::DRAFT,
        self::UNPAID,
        self::PAID,
        self::PARTIAL_PAID,
        self::OVER_DUE,
        self::CANCELLED,
        self::REFUND,
        self::PENDING,
    ];

}
