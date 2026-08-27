<?php

namespace App\Enums;

enum ActivityActionEnum: string
{
    case CREATE = 'CREATE';
    case UPDATE = 'UPDATE';
    case DELETE = 'DELETE';
    case APPROVE = 'APPROVE';
    case LOGIN = 'LOGIN';
    case LOGOUT = 'LOGOUT';
    case EXPORT = 'EXPORT';
    case VIEW = 'VIEW';

    public function label(): string
    {
        return match ($this) {
            self::CREATE => 'Tambah',
            self::UPDATE => 'Ubah',
            self::DELETE => 'Hapus',
            self::APPROVE => 'Setujui',
            self::LOGIN => 'Login',
            self::LOGOUT => 'Logout',
            self::EXPORT => 'Export',
            self::VIEW => 'Lihat',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CREATE => 'bg-green-100 text-green-700',
            self::UPDATE => 'bg-blue-100 text-blue-700',
            self::DELETE => 'bg-red-100 text-red-700',
            self::APPROVE => 'bg-purple-100 text-purple-700',
            self::LOGIN => 'bg-emerald-100 text-emerald-700',
            self::LOGOUT => 'bg-gray-100 text-gray-700',
            self::EXPORT => 'bg-amber-100 text-amber-700',
            self::VIEW => 'bg-slate-100 text-slate-700',
        };
    }
}
