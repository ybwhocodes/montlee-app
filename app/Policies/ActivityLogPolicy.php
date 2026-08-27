<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role?->name, [
            UserRoleEnum::OWNER->value,
            UserRoleEnum::SUPERVISOR->value,
        ], true);
    }

    public function view(User $user, ActivityLog $log): bool
    {
        return $this->viewAny($user);
    }

    public function export(User $user): bool
    {
        return $this->viewAny($user);
    }
}
