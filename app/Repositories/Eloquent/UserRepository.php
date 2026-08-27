<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new User);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function findByRole(int $roleId)
    {
        return $this->model->where('role_id', $roleId)->get();
    }

    public function getUsersByRoleName(string $roleName)
    {
        return $this->model->whereHas('role', function ($q) use ($roleName) {
            $q->where('name', $roleName);
        })->get();
    }
}
