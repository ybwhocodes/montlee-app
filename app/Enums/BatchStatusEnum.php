<?php

namespace App\Enums;

enum BatchStatusEnum: string
{
    case PREPARATION = 'PREPARATION';
    case ACTIVE = 'ACTIVE';
    case HARVEST_PARTIAL = 'HARVEST_PARTIAL';
    case HARVEST_COMPLETED = 'HARVEST_COMPLETED';
    case CANCELLED = 'CANCELLED';
}
