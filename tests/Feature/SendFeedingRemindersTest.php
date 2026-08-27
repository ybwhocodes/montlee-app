<?php

namespace Tests\Feature;

use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Enums\FeedingSessionEnum;
use App\Enums\UserRoleEnum;
use App\Models\Batch;
use App\Models\BatchPond;
use App\Models\Feeding;
use App\Models\Pond;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SendFeedingRemindersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Carbon::setTestNow(now()->setHour(8)->setMinute(0)->setSecond(0));
    }

    public function test_creates_notification_for_missed_morning_feeding(): void
    {
        $petugasRole = Role::query()->where('name', UserRoleEnum::PETUGAS->value)->first();
        $petugas = User::factory()->create(['role_id' => $petugasRole->id, 'status' => true]);

        $batch = Batch::factory()->create(['status' => BatchStatusEnum::ACTIVE->value]);
        $pond = Pond::factory()->create();
        BatchPond::create([
            'batch_id' => $batch->id,
            'pond_id' => $pond->id,
            'seed_qty' => 1000,
            'status' => BatchPondStatusEnum::ACTIVE->value,
        ]);

        $this->artisan('notifications:feeding-reminders', ['--date' => now()->toDateString()])
            ->expectsOutputToContain('Notifikasi pakan terlewat dibuat')
            ->assertExitCode(0);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $petugas->id,
            'type' => 'FEEDING',
        ]);
    }

    public function test_does_not_create_notification_when_feeding_exists(): void
    {
        $petugasRole = Role::query()->where('name', UserRoleEnum::PETUGAS->value)->first();
        User::factory()->create(['role_id' => $petugasRole->id, 'status' => true]);

        $batch = Batch::factory()->create(['status' => BatchStatusEnum::ACTIVE->value]);
        $pond = Pond::factory()->create();
        BatchPond::create([
            'batch_id' => $batch->id,
            'pond_id' => $pond->id,
            'seed_qty' => 1000,
            'status' => BatchPondStatusEnum::ACTIVE->value,
        ]);

        Feeding::factory()->create([
            'batch_id' => $batch->id,
            'pond_id' => $pond->id,
            'session' => FeedingSessionEnum::MORNING->value,
            'feeding_date' => now()->toDateString(),
        ]);

        $this->artisan('notifications:feeding-reminders', ['--date' => now()->toDateString()])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('notifications', [
            'batch_id' => $batch->id,
            'type' => 'FEEDING',
        ]);
    }
}
