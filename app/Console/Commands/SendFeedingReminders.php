<?php

namespace App\Console\Commands;

use App\Enums\BatchStatusEnum;
use App\Enums\BatchPondStatusEnum;
use App\Enums\FeedingSessionEnum;
use App\Enums\NotificationTypeEnum;
use App\Models\BatchPond;
use App\Models\Feeding;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendFeedingReminders extends Command
{
    protected $signature = 'notifications:feeding-reminders {--date= : Tanggal yang dicek (default hari ini)}';

    protected $description = 'Kirim notifikasi untuk pakan yang belum dilakukan pada sesi tertentu';

    public function __construct(
        protected NotificationService $notificationService,
        protected UserRepositoryInterface $userRepository,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::today();
        $now = Carbon::now();

        $expectedSessions = $this->resolveExpectedSessions($now);

        if (empty($expectedSessions)) {
            $this->info("Tidak ada sesi pakan yang diharapkan pada jam {$now->format('H:i')}.");
            return self::SUCCESS;
        }

        $petugas = $this->userRepository->getUsersByRoleName('Petugas');

        if ($petugas->isEmpty()) {
            $this->warn('Tidak ada user dengan role Petugas.');
            return self::SUCCESS;
        }

        $activeBatchPonds = BatchPond::query()
            ->where('status', BatchPondStatusEnum::ACTIVE->value)
            ->whereHas('batch', fn ($q) => $q->where('status', BatchStatusEnum::ACTIVE->value))
            ->get();

        if ($activeBatchPonds->isEmpty()) {
            $this->info('Tidak ada batch aktif yang memerlukan pakan.');
            return self::SUCCESS;
        }

        $notificationsCreated = 0;

        foreach ($expectedSessions as $session) {
            foreach ($activeBatchPonds as $batchPond) {
                $feedingExists = Feeding::query()
                    ->where('batch_id', $batchPond->batch_id)
                    ->where('pond_id', $batchPond->pond_id)
                    ->where('session', $session->value)
                    ->whereDate('feeding_date', $date)
                    ->exists();

                if ($feedingExists) {
                    continue;
                }

                foreach ($petugas as $user) {
                    $this->notificationService->notifyFeedingMissed(
                        $user->id,
                        $session->value,
                        $batchPond->batch_id,
                    );
                    $notificationsCreated++;
                }
            }
        }

        $this->info("Notifikasi pakan terlewat dibuat: {$notificationsCreated}");
        return self::SUCCESS;
    }

    protected function resolveExpectedSessions(Carbon $now): array
    {
        $hour = (int) $now->format('H');

        return match (true) {
            $hour >= 6 && $hour < 10 => [FeedingSessionEnum::MORNING],
            $hour >= 11 && $hour < 14 => [FeedingSessionEnum::AFTERNOON],
            $hour >= 16 && $hour < 19 => [FeedingSessionEnum::EVENING],
            $hour >= 20 && $hour < 23 => [FeedingSessionEnum::NIGHT],
            default => [],
        };
    }
}
