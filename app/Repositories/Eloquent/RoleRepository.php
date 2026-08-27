<?php

namespace App\Repositories\Eloquent;

use App\Models\Role;
use App\Repositories\Contracts\RoleRepositoryInterface;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Role);
    }

    public function findByName(string $name): ?Role
    {
        return $this->model->where('name', $name)->first();
    }

    public function firstOrCreate(string $name, ?string $description = null): Role
    {
        return $this->model->firstOrCreate(
            ['name' => $name],
            ['description' => $description],
        );
    }
}
