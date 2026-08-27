<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\Feeding;
use App\Models\User;

class FeedingPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
            UserRoleEnum::PETUGAS->value,
        ], true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
            UserRoleEnum::PETUGAS->value,
        ], true);
    }

    public function update(User $user, Feeding $feeding): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function delete(User $user, Feeding $feeding): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }
}
