<?php

namespace App\Enums;

enum ActivityModuleEnum: string
{
    case USER = 'USER';
    case POND = 'POND';
    case BATCH = 'BATCH';
    case FEEDING = 'FEEDING';
    case MORTALITY = 'MORTALITY';
    case POND_CONDITION = 'POND_CONDITION';
    case HARVEST = 'HARVEST';
    case OPERATIONAL_COST = 'OPERATIONAL_COST';
    case NOTIFICATION = 'NOTIFICATION';
    case AUTH = 'AUTH';
    case REPORT = 'REPORT';

    public function label(): string
    {
        return match ($this) {
            self::USER => 'Pengguna',
            self::POND => 'Kolam',
            self::BATCH => 'Batch',
            self::FEEDING => 'Pakan',
            self::MORTALITY => 'Mortalitas',
            self::POND_CONDITION => 'Kondisi Kolam',
            self::HARVEST => 'Panen',
            self::OPERATIONAL_COST => 'Biaya Operasional',
            self::NOTIFICATION => 'Notifikasi',
            self::AUTH => 'Autentikasi',
            self::REPORT => 'Laporan',
        };
    }
}
