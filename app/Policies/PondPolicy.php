<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\Pond;
use App\Models\User;

class PondPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function view(User $user, Pond $pond): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function create(User $user): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }

    public function update(User $user, Pond $pond): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }

    public function delete(User $user, Pond $pond): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }
}
