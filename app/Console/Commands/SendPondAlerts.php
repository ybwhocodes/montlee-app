<?php

namespace App\Console\Commands;

use App\Enums\NotificationTypeEnum;
use App\Enums\PondStatusEnum;
use App\Models\Pond;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendPondAlerts extends Command
{
    protected $signature = 'notifications:pond-alerts {--days=7 : Ambang hari dalam status MAINTENANCE}';

    protected $description = 'Kirim notifikasi untuk kolam yang butuh perhatian';

    public function __construct(
        protected NotificationService $notificationService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $threshold = Carbon::now()->subDays($days);

        $ponds = Pond::query()
            ->where('status', PondStatusEnum::MAINTENANCE->value)
            ->where('updated_at', '<=', $threshold)
            ->get();

        if ($ponds->isEmpty()) {
            $this->info("Tidak ada kolam yang butuh perhatian.");
            return self::SUCCESS;
        }

        $count = 0;
        foreach ($ponds as $pond) {
            $daysInMaintenance = (int) Carbon::parse($pond->updated_at)->diffInDays(Carbon::now());
            $this->notificationService->notifyPondMaintenance($pond->id, $pond->code, $daysInMaintenance);
            $count++;
        }

        $this->info("Notifikasi kolam dibuat: {$count}.");
        return self::SUCCESS;
    }
}
