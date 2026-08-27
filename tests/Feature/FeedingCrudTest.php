<?php

namespace Tests\Feature;

use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Enums\FeedingSessionEnum;
use App\Enums\PondStatusEnum;
use App\Enums\UserRoleEnum;
use App\Models\Batch;
use App\Models\BatchPond;
use App\Models\Feeding;
use App\Models\Pond;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedingCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $supervisor;
    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $ownerRole      = Role::query()->where('name', UserRoleEnum::OWNER->value)->first();
        $supervisorRole = Role::query()->where('name', UserRoleEnum::SUPERVISOR->value)->first();
        $petugasRole    = Role::query()->where('name', UserRoleEnum::PETUGAS->value)->first();

        $this->owner      = User::factory()->create(['role_id' => $ownerRole->id, 'status' => true]);
        $this->supervisor = User::factory()->create(['role_id' => $supervisorRole->id, 'status' => true]);
        $this->petugas    = User::factory()->create(['role_id' => $petugasRole->id, 'status' => true]);
    }

    public function test_petugas_can_view_feedings_index(): void
    {
        $this->actingAs($this->petugas);

        $this->get(route('feedings.index'))->assertOk();
    }

    public function test_petugas_can_create_feeding(): void
    {
        $this->actingAs($this->petugas);

        [$batch, $pond] = $this->createActiveAssignment();

        $response = $this->post(route('feedings.store'), [
            'batch_id'     => $batch->id,
            'pond_id'      => $pond->id,
            'feeding_date' => '2026-06-07',
            'feeding_time' => '08:00',
            'session'      => FeedingSessionEnum::MORNING->value,
            'feed_qty_kg'  => 12.5,
            'latitude'     => '-6.20880000',
            'longitude'    => '106.84560000',
        ]);

        $response->assertRedirect(route('feedings.index'));

        $this->assertDatabaseHas('feedings', [
            'batch_id' => $batch->id,
            'pond_id'  => $pond->id,
            'user_id'  => $this->petugas->id,
            'session'  => FeedingSessionEnum::MORNING->value,
        ]);
    }

    public function test_duplicate_feeding_same_session_is_rejected(): void
    {
        $this->actingAs($this->petugas);

        [$batch, $pond] = $this->createActiveAssignment();

        Feeding::factory()->create([
            'batch_id'     => $batch->id,
            'pond_id'      => $pond->id,
            'user_id'      => $this->petugas->id,
            'feeding_date' => '2026-06-07',
            'session'      => FeedingSessionEnum::MORNING->value,
        ]);

        $response = $this->post(route('feedings.store'), [
            'batch_id'     => $batch->id,
            'pond_id'      => $pond->id,
            'feeding_date' => '2026-06-07',
            'feeding_time' => '08:00',
            'session'      => FeedingSessionEnum::MORNING->value,
            'feed_qty_kg'  => 10,
        ]);

        $response->assertSessionHasErrors('session');
    }

    public function test_supervisor_can_update_feeding(): void
    {
        $this->actingAs($this->supervisor);

        [$batch, $pond] = $this->createActiveAssignment();
        $feeding = Feeding::factory()->create([
            'batch_id' => $batch->id,
            'pond_id'  => $pond->id,
            'user_id'  => $this->petugas->id,
        ]);

        $response = $this->patch(route('feedings.update', $feeding), [
            'batch_id'     => $batch->id,
            'pond_id'      => $pond->id,
            'feeding_date' => $feeding->feeding_date->format('Y-m-d'),
            'feeding_time' => '09:00',
            'session'      => FeedingSessionEnum::AFTERNOON->value,
            'feed_qty_kg'  => 20,
        ]);

        $response->assertRedirect(route('feedings.index'));
        $this->assertDatabaseHas('feedings', ['id' => $feeding->id, 'feed_qty_kg' => 20]);
    }

    public function test_owner_can_delete_feeding(): void
    {
        $this->actingAs($this->owner);

        $feeding = Feeding::factory()->create(['user_id' => $this->petugas->id]);

        $this->delete(route('feedings.destroy', $feeding))->assertRedirect(route('feedings.index'));
        $this->assertDatabaseMissing('feedings', ['id' => $feeding->id]);
    }

    private function createActiveAssignment(): array
    {
        $batch = Batch::factory()->create(['status' => BatchStatusEnum::ACTIVE->value]);
        $pond  = Pond::factory()->create(['status' => PondStatusEnum::ACTIVE->value]);

        BatchPond::create([
            'batch_id' => $batch->id,
            'pond_id'  => $pond->id,
            'seed_qty' => 10000,
            'status'   => BatchPondStatusEnum::ACTIVE->value,
        ]);

        return [$batch, $pond];
    }
}
