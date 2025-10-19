<?php

namespace App\Enums\Api\Rental\Status;

enum ContractStatus: string
{
    // Status
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case TERMINATED = 'terminated';
    case PENDING = 'pending';
    case EXPIRED = 'expired';

}