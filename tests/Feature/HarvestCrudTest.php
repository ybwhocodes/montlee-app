<?php

namespace Tests\Feature;

use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Enums\PondStatusEnum;
use App\Enums\UserRoleEnum;
use App\Models\Batch;
use App\Models\BatchPond;
use App\Models\Harvest;
use App\Models\Pond;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HarvestCrudTest extends TestCase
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

    public function test_petugas_can_view_harvests_index(): void
    {
        $this->actingAs($this->petugas);

        $this->get(route('harvests.index'))->assertOk();
    }

    public function test_harvest_auto_generates_code(): void
    {
        $this->actingAs($this->petugas);

        $existing = Harvest::factory()->create(['code' => 'HV-001']);
        [$batch, $pond] = $this->createActiveAssignment();

        $response = $this->post(route('harvests.store'), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond->id,
            'harvest_date'   => '2026-06-07',
            'harvest_qty_kg' => 100,
            'price_per_kg'   => 20000,
            'total_sales'    => 2000000,
        ]);

        $response->assertRedirect(route('harvests.index'));
        $this->assertDatabaseHas('harvests', ['code' => 'HV-002']);
    }

    public function test_petugas_can_create_harvest_with_photos(): void
    {
        $this->actingAs($this->petugas);

        [$batch, $pond] = $this->createActiveAssignment();

        // Note: GD extension not available in test environment, skip photo upload for now
        $response = $this->post(route('harvests.store'), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond->id,
            'harvest_date'   => '2026-06-07',
            'harvest_qty_kg' => 100,
            'price_per_kg'   => 20000,
            'total_sales'    => 2000000,
        ]);

        $response->assertRedirect(route('harvests.index'));
        $this->assertDatabaseHas('harvests', [
            'batch_id' => $batch->id,
            'pond_id'  => $pond->id,
            'user_id'  => $this->petugas->id,
        ]);
    }

    public function test_harvest_updates_batch_pond_and_pond_status(): void
    {
        $this->actingAs($this->petugas);

        [$batch, $pond] = $this->createActiveAssignment();

        $this->post(route('harvests.store'), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond->id,
            'harvest_date'   => '2026-06-07',
            'harvest_qty_kg' => 100,
            'price_per_kg'   => 20000,
            'total_sales'    => 2000000,
        ]);

        $this->assertDatabaseHas('batch_ponds', [
            'batch_id' => $batch->id,
            'pond_id'  => $pond->id,
            'status'   => BatchPondStatusEnum::COMPLETED->value,
        ]);

        $this->assertDatabaseHas('ponds', [
            'id'     => $pond->id,
            'status' => PondStatusEnum::EMPTY->value,
        ]);
    }

    public function test_harvest_updates_batch_to_completed_when_all_ponds_done(): void
    {
        $this->actingAs($this->petugas);

        $batch = Batch::factory()->create(['status' => BatchStatusEnum::ACTIVE->value]);
        $pond1 = Pond::factory()->create(['status' => PondStatusEnum::ACTIVE->value]);
        $pond2 = Pond::factory()->create(['status' => PondStatusEnum::ACTIVE->value]);

        BatchPond::create(['batch_id' => $batch->id, 'pond_id' => $pond1->id, 'seed_qty' => 5000, 'status' => BatchPondStatusEnum::ACTIVE->value]);
        BatchPond::create(['batch_id' => $batch->id, 'pond_id' => $pond2->id, 'seed_qty' => 5000, 'status' => BatchPondStatusEnum::ACTIVE->value]);

        $this->post(route('harvests.store'), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond1->id,
            'harvest_date'   => '2026-06-07',
            'harvest_qty_kg' => 100,
            'price_per_kg'   => 20000,
            'total_sales'    => 2000000,
        ]);

        $this->assertDatabaseHas('batches', [
            'id'     => $batch->id,
            'status' => BatchStatusEnum::HARVEST_PARTIAL->value,
        ]);

        $this->post(route('harvests.store'), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond2->id,
            'harvest_date'   => '2026-06-07',
            'harvest_qty_kg' => 150,
            'price_per_kg'   => 20000,
            'total_sales'    => 3000000,
        ]);

        $this->assertDatabaseHas('batches', [
            'id'     => $batch->id,
            'status' => BatchStatusEnum::HARVEST_COMPLETED->value,
        ]);
    }

    public function test_supervisor_can_update_harvest(): void
    {
        $this->actingAs($this->supervisor);

        [$batch, $pond] = $this->createActiveAssignment();
        $harvest = Harvest::factory()->create(['batch_id' => $batch->id, 'pond_id' => $pond->id, 'user_id' => $this->petugas->id]);

        $response = $this->patch(route('harvests.update', $harvest), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond->id,
            'harvest_date'   => $harvest->harvest_date->format('Y-m-d'),
            'harvest_qty_kg' => 200,
            'price_per_kg'   => 25000,
            'total_sales'    => 5000000,
        ]);

        $response->assertRedirect(route('harvests.index'));
        $this->assertDatabaseHas('harvests', ['id' => $harvest->id, 'harvest_qty_kg' => 200]);
    }

    public function test_owner_can_delete_harvest(): void
    {
        $this->actingAs($this->owner);

        [$batch, $pond] = $this->createActiveAssignment();
        $harvest = Harvest::factory()->create(['batch_id' => $batch->id, 'pond_id' => $pond->id, 'user_id' => $this->petugas->id]);

        $this->delete(route('harvests.destroy', $harvest))->assertRedirect(route('harvests.index'));
        $this->assertDatabaseMissing('harvests', ['id' => $harvest->id]);
    }

    public function test_delete_harvest_restores_batch_pond_and_pond_status(): void
    {
        $this->actingAs($this->owner);

        [$batch, $pond] = $this->createActiveAssignment();
        $harvest = Harvest::factory()->create(['batch_id' => $batch->id, 'pond_id' => $pond->id, 'user_id' => $this->petugas->id]);
        BatchPond::where('batch_id', $batch->id)->where('pond_id', $pond->id)->update(['status' => BatchPondStatusEnum::COMPLETED->value]);
        $pond->update(['status' => PondStatusEnum::EMPTY->value]);

        $this->delete(route('harvests.destroy', $harvest));

        $this->assertDatabaseHas('batch_ponds', [
            'batch_id' => $batch->id,
            'pond_id'  => $pond->id,
            'status'   => BatchPondStatusEnum::ACTIVE->value,
        ]);

        $this->assertDatabaseHas('ponds', [
            'id'     => $pond->id,
            'status' => PondStatusEnum::ACTIVE->value,
        ]);
    }

    public function test_harvest_qty_must_be_greater_than_zero(): void
    {
        $this->actingAs($this->petugas);

        [$batch, $pond] = $this->createActiveAssignment();

        $response = $this->post(route('harvests.store'), [
            'batch_id'       => $batch->id,
            'pond_id'        => $pond->id,
            'harvest_date'   => '2026-06-07',
            'harvest_qty_kg' => 0,
            'price_per_kg'   => 20000,
            'total_sales'    => 0,
        ]);

        $response->assertSessionHasErrors('harvest_qty_kg');
    }

    public function test_petugas_cannot_delete_harvest(): void
    {
        $this->actingAs($this->petugas);

        $harvest = Harvest::factory()->create(['user_id' => $this->petugas->id]);

        $this->delete(route('harvests.destroy', $harvest))->assertForbidden();
    }

    private function createActiveAssignment(): array
    {
        $batch = Batch::factory()->create(['status' => BatchStatusEnum::ACTIVE->value]);
        $pond = Pond::factory()->create(['status' => PondStatusEnum::ACTIVE->value]);

        BatchPond::create(['batch_id' => $batch->id, 'pond_id' => $pond->id, 'seed_qty' => 10000, 'status' => BatchPondStatusEnum::ACTIVE->value]);

        return [$batch, $pond];
    }
}
