<?php

namespace App\Services;

use App\Models\Role;
use App\Repositories\Contracts\RoleRepositoryInterface;

class RoleService extends BaseService
{
    public function __construct(private RoleRepositoryInterface $roleRepository)
    {
        parent::__construct($roleRepository);
    }

    public function findByName(string $name): ?Role
    {
        return $this->roleRepository->findByName($name);
    }

    public function firstOrCreate(string $name, ?string $description = null): Role
    {
        return $this->roleRepository->firstOrCreate($name, $description);
    }
}
