<?php

namespace App\Enums;

enum PondStatusEnum: string
{
    case EMPTY = 'EMPTY';
    case ACTIVE = 'ACTIVE';
    case MAINTENANCE = 'MAINTENANCE';
    case BROKEN = 'BROKEN';
}
