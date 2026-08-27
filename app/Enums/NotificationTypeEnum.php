<?php

namespace App\Enums;

enum NotificationTypeEnum: string
{
    case FEEDING = 'FEEDING';
    case BATCH = 'BATCH';
    case HARVEST = 'HARVEST';
    case SYSTEM = 'SYSTEM';
    case ALERT = 'ALERT';

    public function label(): string
    {
        return match ($this) {
            self::FEEDING => 'Pakan',
            self::BATCH => 'Batch',
            self::HARVEST => 'Panen',
            self::SYSTEM => 'Sistem',
            self::ALERT => 'Peringatan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::FEEDING => 'bg-blue-100 text-blue-700 border-blue-200',
            self::BATCH => 'bg-purple-100 text-purple-700 border-purple-200',
            self::HARVEST => 'bg-amber-100 text-amber-700 border-amber-200',
            self::SYSTEM => 'bg-gray-100 text-gray-700 border-gray-200',
            self::ALERT => 'bg-red-100 text-red-700 border-red-200',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::FEEDING => 'restaurant',
            self::BATCH => 'inventory_2',
            self::HARVEST => 'agriculture',
            self::SYSTEM => 'info',
            self::ALERT => 'warning',
        };
    }
}
