<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case OWNER = 'Owner';
    case SUPERVISOR = 'Supervisor';
    case PETUGAS = 'Petugas';
}
