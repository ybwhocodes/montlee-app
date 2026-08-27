<?php

namespace App\Console\Commands;

use App\Enums\BatchStatusEnum;
use App\Models\Batch;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendHarvestReminders extends Command
{
    protected $signature = 'notifications:harvest-reminders {--days=75 : Ambang umur panen dalam hari}';

    protected $description = 'Kirim notifikasi harvest untuk batch yang mendekati umur panen';

    public function __construct(
        protected NotificationService $notificationService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $threshold = Carbon::today()->subDays($days);

        $batches = Batch::query()
            ->whereIn('status', [BatchStatusEnum::ACTIVE->value, BatchStatusEnum::HARVEST_PARTIAL->value])
            ->whereDate('seed_date', '<=', $threshold)
            ->get();

        if ($batches->isEmpty()) {
            $this->info("Tidak ada batch yang mendekati umur panen ({$days}+ hari).");
            return self::SUCCESS;
        }

        $count = 0;
        foreach ($batches as $batch) {
            $this->notificationService->notifyHarvestReady($batch->id, $batch->code);
            $count++;
        }

        $this->info("Notifikasi harvest dibuat: {$count} batch.");
        return self::SUCCESS;
    }
}
