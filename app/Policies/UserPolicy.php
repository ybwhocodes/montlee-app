<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }

    public function view(User $user, User $model): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value || $user->id === $model->id;
    }

    public function create(User $user): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value;
    }

    public function update(User $user, User $model): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value || $user->id === $model->id;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->role?->name === UserRoleEnum::OWNER->value && $user->id !== $model->id;
    }
}
