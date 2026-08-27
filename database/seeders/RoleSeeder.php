<?php

namespace Database\Seeders;

use App\Enums\UserRoleEnum;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => UserRoleEnum::OWNER->value, 'description' => 'Full access to all features'],
            ['name' => UserRoleEnum::SUPERVISOR->value, 'description' => 'Monitor operations and validate activities'],
            ['name' => UserRoleEnum::PETUGAS->value, 'description' => 'Input feeding, mortality, pond conditions, and harvest'],
        ];

        foreach ($roles as $role) {
            Role::query()->firstOrCreate([
                'name' => $role['name'],
            ], [
                'description' => $role['description'],
            ]);
        }
    }
}
