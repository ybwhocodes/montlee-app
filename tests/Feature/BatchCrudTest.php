<?php

namespace Tests\Feature;

use App\Enums\BatchStatusEnum;
use App\Enums\PondStatusEnum;
use App\Enums\UserRoleEnum;
use App\Models\Batch;
use App\Models\Pond;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BatchCrudTest extends TestCase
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

        $this->owner = User::factory()->create(['role_id' => $ownerRole->id, 'status' => true]);
        $this->supervisor = User::factory()->create(['role_id' => $supervisorRole->id, 'status' => true]);
        $this->petugas = User::factory()->create(['role_id' => $petugasRole->id, 'status' => true]);
    }

    public function test_owner_can_view_batches_index(): void
    {
        $this->actingAs($this->owner);

        $this->get(route('batches.index'))->assertOk();
    }

    public function test_supervisor_can_view_batches_index(): void
    {
        $this->actingAs($this->supervisor);

        $this->get(route('batches.index'))->assertOk();
    }

    public function test_petugas_cannot_view_batches_index(): void
    {
        $this->actingAs($this->petugas);

        $this->get(route('batches.index'))->assertForbidden();
    }

    public function test_owner_can_create_batch_with_pond_assignment(): void
    {
        $this->actingAs($this->owner);

        $pond = Pond::factory()->create(['status' => PondStatusEnum::EMPTY->value]);

        $response = $this->post(route('batches.store'), [
            'name'       => 'Batch 1',
            'seed_date'  => '2026-06-07',
            'total_seed' => 10000,
            'fish_type'  => 'Lele',
            'seed_size'  => '5-7 cm',
            'supplier'   => 'Supplier A',
            'seed_price' => 2500000,
            'status'     => BatchStatusEnum::PREPARATION->value,
            'pond_ids'   => [$pond->id],
            'seed_qty'   => [10000],
        ]);

        $response->assertRedirect(route('batches.index'));

        $this->assertDatabaseHas('batches', ['name' => 'Batch 1']);
        $this->assertDatabaseHas('batch_ponds', ['pond_id' => $pond->id, 'seed_qty' => 10000]);
        $this->assertDatabaseHas('ponds', ['id' => $pond->id, 'status' => PondStatusEnum::ACTIVE->value]);
    }

    public function test_supervisor_can_create_batch(): void
    {
        $this->actingAs($this->supervisor);

        $response = $this->post(route('batches.store'), [
            'name'       => 'Supervisor Batch',
            'seed_date'  => '2026-06-07',
            'total_seed' => 5000,
            'status'     => BatchStatusEnum::PREPARATION->value,
        ]);

        $response->assertRedirect(route('batches.index'));
        $this->assertDatabaseHas('batches', ['name' => 'Supervisor Batch']);
    }

    public function test_owner_can_update_batch(): void
    {
        $this->actingAs($this->owner);

        $batch = Batch::factory()->create(['status' => BatchStatusEnum::PREPARATION->value]);

        $response = $this->patch(route('batches.update', $batch), [
            'code'       => $batch->code,
            'name'       => 'Updated Batch',
            'seed_date'  => $batch->seed_date->format('Y-m-d'),
            'total_seed' => 15000,
            'fish_type'  => $batch->fish_type,
            'seed_size'  => $batch->seed_size,
            'supplier'   => $batch->supplier,
            'seed_price' => $batch->seed_price,
            'status'     => BatchStatusEnum::ACTIVE->value,
        ]);

        $response->assertRedirect(route('batches.index'));
        $this->assertDatabaseHas('batches', ['id' => $batch->id, 'name' => 'Updated Batch']);
    }

    public function test_owner_can_delete_batch(): void
    {
        $this->actingAs($this->owner);

        $batch = Batch::factory()->create();

        $this->delete(route('batches.destroy', $batch))->assertRedirect(route('batches.index'));
        $this->assertSoftDeleted('batches', ['id' => $batch->id]);
    }

    public function test_batch_code_is_auto_generated(): void
    {
        $this->actingAs($this->owner);

        Batch::factory()->create(['code' => 'BT-001']);

        $this->post(route('batches.store'), [
            'name'       => 'Auto Code Batch',
            'seed_date'  => '2026-06-07',
            'total_seed' => 5000,
            'status'     => BatchStatusEnum::PREPARATION->value,
        ])->assertRedirect(route('batches.index'));

        $this->assertDatabaseHas('batches', ['name' => 'Auto Code Batch', 'code' => 'BT-002']);
    }

    public function test_batch_total_seed_must_be_positive(): void
    {
        $this->actingAs($this->owner);

        $response = $this->post(route('batches.store'), [
            'name'       => 'Invalid Batch',
            'seed_date'  => '2026-06-07',
            'total_seed' => 0,
            'status'     => BatchStatusEnum::PREPARATION->value,
        ]);

        $response->assertSessionHasErrors('total_seed');
    }
}
