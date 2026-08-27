<?php

namespace Tests\Feature;

use App\Enums\UserRoleEnum;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsAndReportsAccessTest extends TestCase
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

    public function test_owner_can_view_analytics(): void
    {
        $this->actingAs($this->owner)->get(route('analytics.index'))->assertOk();
    }

    public function test_supervisor_can_view_analytics(): void
    {
        $this->actingAs($this->supervisor)->get(route('analytics.index'))->assertOk();
    }

    public function test_petugas_cannot_view_analytics(): void
    {
        $this->actingAs($this->petugas)->get(route('analytics.index'))->assertForbidden();
    }

    public function test_owner_can_view_reports_feedings(): void
    {
        $this->actingAs($this->owner)->get(route('reports.index', ['tab' => 'feedings']))->assertOk();
    }

    public function test_owner_can_view_reports_harvests(): void
    {
        $this->actingAs($this->owner)->get(route('reports.index', ['tab' => 'harvests']))->assertOk();
    }

    public function test_supervisor_can_view_reports(): void
    {
        $this->actingAs($this->supervisor)->get(route('reports.index'))->assertOk();
    }

    public function test_petugas_cannot_view_reports(): void
    {
        $this->actingAs($this->petugas)->get(route('reports.index'))->assertForbidden();
    }
}
