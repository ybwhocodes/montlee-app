<?php

namespace Tests\Feature;

use App\Enums\UserRoleEnum;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Role $petugasRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $ownerRole = Role::query()->where('name', UserRoleEnum::OWNER->value)->first();
        $this->petugasRole = Role::query()->where('name', UserRoleEnum::PETUGAS->value)->first();

        $this->owner = User::factory()->create([
            'role_id' => $ownerRole->id,
            'status' => true,
        ]);
    }

    public function test_owner_can_view_users_index(): void
    {
        $this->actingAs($this->owner);

        $response = $this->get(route('users.index'));

        $response->assertOk();
    }

    public function test_non_owner_cannot_view_users_index(): void
    {
        $petugas = User::factory()->create([
            'role_id' => $this->petugasRole->id,
            'status' => true,
        ]);

        $this->actingAs($petugas);

        $response = $this->get(route('users.index'));

        $response->assertForbidden();
    }

    public function test_owner_can_create_user(): void
    {
        $this->actingAs($this->owner);

        $response = $this->post(route('users.store'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'role_id' => $this->petugasRole->id,
            'status' => true,
        ]);

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'role_id' => $this->petugasRole->id,
        ]);
    }

    public function test_owner_can_update_user(): void
    {
        $this->actingAs($this->owner);

        $user = User::factory()->create([
            'role_id' => $this->petugasRole->id,
        ]);

        $response = $this->patch(route('users.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'role_id' => $this->petugasRole->id,
            'status' => false,
        ]);

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'status' => false,
        ]);
    }

    public function test_owner_can_delete_user(): void
    {
        $this->actingAs($this->owner);

        $user = User::factory()->create([
            'role_id' => $this->petugasRole->id,
        ]);

        $response = $this->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_owner_cannot_delete_self(): void
    {
        $this->actingAs($this->owner);

        $response = $this->delete(route('users.destroy', $this->owner));

        $response->assertForbidden();
    }
}
