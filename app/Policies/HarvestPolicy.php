<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\Harvest;
use App\Models\User;

class HarvestPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
            UserRoleEnum::PETUGAS->value,
        ], true);
    }

    public function view(User $user, Harvest $harvest): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Harvest $harvest): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function delete(User $user, Harvest $harvest): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }
}
