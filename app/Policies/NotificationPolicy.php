<?php

namespace App\Policies;

use App\Enums\UserRoleEnum;
use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role !== null;
    }

    public function view(User $user, Notification $notification): bool
    {
        return $notification->user_id === $user->id
            || $notification->user_id === null;
    }

    public function markAsRead(User $user, Notification $notification): bool
    {
        return $notification->user_id === $user->id;
    }

    public function markAllAsRead(User $user): bool
    {
        return $user->role !== null;
    }

    public function delete(User $user, Notification $notification): bool
    {
        if ($user->role?->name === UserRoleEnum::OWNER->value) {
            return true;
        }

        return $notification->user_id === $user->id;
    }
}
