<?php

namespace Tests\Feature;

use App\Enums\PondStatusEnum;
use App\Enums\UserRoleEnum;
use App\Models\Pond;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PondCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $supervisor;
    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $ownerRole = Role::query()->where('name', UserRoleEnum::OWNER->value)->first();
        $supervisorRole = Role::query()->where('name', UserRoleEnum::SUPERVISOR->value)->first();
        $petugasRole = Role::query()->where('name', UserRoleEnum::PETUGAS->value)->first();

        $this->owner = User::factory()->create([
            'role_id' => $ownerRole->id,
            'status' => true,
        ]);

        $this->supervisor = User::factory()->create([
            'role_id' => $supervisorRole->id,
            'status' => true,
        ]);

        $this->petugas = User::factory()->create([
            'role_id' => $petugasRole->id,
            'status' => true,
        ]);
    }

    public function test_owner_can_view_ponds_index(): void
    {
        $this->actingAs($this->owner);

        $response = $this->get(route('ponds.index'));

        $response->assertOk();
    }

    public function test_supervisor_can_view_ponds_index(): void
    {
        $this->actingAs($this->supervisor);

        $response = $this->get(route('ponds.index'));

        $response->assertOk();
    }

    public function test_petugas_cannot_view_ponds_index(): void
    {
        $this->actingAs($this->petugas);

        $response = $this->get(route('ponds.index'));

        $response->assertForbidden();
    }

    public function test_owner_can_create_pond(): void
    {
        $this->actingAs($this->owner);

        $response = $this->post(route('ponds.store'), [
            'code' => 'PD-001',
            'name' => 'Kolam 1',
            'location' => 'Jakarta',
            'latitude' => '-6.2088',
            'longitude' => '106.8456',
            'size' => '10x20m',
            'capacity' => 10000,
            'pond_type' => 'Beton',
            'status' => PondStatusEnum::EMPTY->value,
            'notes' => 'Test pond',
        ]);

        $response->assertRedirect(route('ponds.index'));

        $this->assertDatabaseHas('ponds', [
            'code' => 'PD-001',
            'name' => 'Kolam 1',
            'status' => PondStatusEnum::EMPTY->value,
        ]);
    }

    public function test_owner_can_update_pond(): void
    {
        $this->actingAs($this->owner);

        $pond = Pond::factory()->create([
            'status' => PondStatusEnum::EMPTY->value,
        ]);

        $response = $this->patch(route('ponds.update', $pond), [
            'code' => $pond->code,
            'name' => 'Updated Name',
            'location' => $pond->location,
            'latitude' => $pond->latitude,
            'longitude' => $pond->longitude,
            'size' => $pond->size,
            'capacity' => $pond->capacity,
            'pond_type' => $pond->pond_type,
            'status' => PondStatusEnum::ACTIVE->value,
            'notes' => 'Updated',
        ]);

        $response->assertRedirect(route('ponds.index'));

        $this->assertDatabaseHas('ponds', [
            'id' => $pond->id,
            'name' => 'Updated Name',
            'status' => PondStatusEnum::ACTIVE->value,
        ]);
    }

    public function test_owner_can_delete_pond(): void
    {
        $this->actingAs($this->owner);

        $pond = Pond::factory()->create();

        $response = $this->delete(route('ponds.destroy', $pond));

        $response->assertRedirect(route('ponds.index'));

        $this->assertSoftDeleted('ponds', ['id' => $pond->id]);
    }

    public function test_pond_code_must_be_unique(): void
    {
        $this->actingAs($this->owner);

        Pond::factory()->create(['code' => 'PD-001']);

        $response = $this->post(route('ponds.store'), [
            'code' => 'PD-001',
            'name' => 'Kolam 2',
            'capacity' => 10000,
            'status' => PondStatusEnum::EMPTY->value,
        ]);

        $response->assertSessionHasErrors('code');
    }

    public function test_pond_capacity_must_be_positive(): void
    {
        $this->actingAs($this->owner);

        $response = $this->post(route('ponds.store'), [
            'code' => 'PD-002',
            'name' => 'Kolam 2',
            'capacity' => 0,
            'status' => PondStatusEnum::EMPTY->value,
        ]);

        $response->assertSessionHasErrors('capacity');
    }

    public function test_pond_code_is_auto_generated_when_empty(): void
    {
        $this->actingAs($this->owner);

        $response = $this->post(route('ponds.store'), [
            'name' => 'Kolam Auto Code',
            'capacity' => 5000,
            'status' => PondStatusEnum::EMPTY->value,
        ]);

        $response->assertRedirect(route('ponds.index'));

        $this->assertDatabaseHas('ponds', [
            'name' => 'Kolam Auto Code',
        ]);

        $pond = Pond::query()->where('name', 'Kolam Auto Code')->first();
        $this->assertNotNull($pond->code);
        $this->assertStringStartsWith('PD-', $pond->code);
    }

    public function test_pond_code_is_auto_incremented(): void
    {
        $this->actingAs($this->owner);

        Pond::factory()->create(['code' => 'PD-001']);
        Pond::factory()->create(['code' => 'PD-002']);

        $response = $this->post(route('ponds.store'), [
            'name' => 'Kolam Auto Increment',
            'capacity' => 5000,
            'status' => PondStatusEnum::EMPTY->value,
        ]);

        $response->assertRedirect(route('ponds.index'));

        $pond = Pond::query()->where('name', 'Kolam Auto Increment')->first();
        $this->assertEquals('PD-003', $pond->code);
    }
}
