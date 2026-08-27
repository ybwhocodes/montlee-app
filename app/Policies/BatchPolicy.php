<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\Batch;
use App\Models\User;

class BatchPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function view(User $user, Batch $batch): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function create(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function update(User $user, Batch $batch): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function delete(User $user, Batch $batch): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }
}
