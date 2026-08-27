<?php

namespace Tests\Unit;

use App\Models\Role;
use App\Models\User;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private UserRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = new UserRepository;
    }

    public function test_it_can_find_user_by_email(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $found = $this->repository->findByEmail('test@example.com');

        $this->assertNotNull($found);
        $this->assertEquals($user->id, $found->id);
    }

    public function test_it_returns_null_when_email_not_found(): void
    {
        $found = $this->repository->findByEmail('nonexistent@example.com');

        $this->assertNull($found);
    }

    public function test_it_can_find_users_by_role(): void
    {
        $role = Role::factory()->create();
        User::factory()->count(3)->create(['role_id' => $role->id]);

        $users = $this->repository->findByRole($role->id);

        $this->assertCount(3, $users);
    }

    public function test_it_can_paginate_users(): void
    {
        User::factory()->count(20)->create();

        $result = $this->repository->paginate(10);

        $this->assertEquals(10, $result->perPage());
        $this->assertEquals(20, $result->total());
    }
}
