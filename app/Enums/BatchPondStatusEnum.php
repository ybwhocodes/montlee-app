<?php

namespace App\Enums;

enum BatchPondStatusEnum: string
{
    case ACTIVE = 'ACTIVE';
    case HARVEST_PARTIAL = 'HARVEST_PARTIAL';
    case COMPLETED = 'COMPLETED';
}
