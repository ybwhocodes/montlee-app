<?php

namespace App\Services;

use App\Enums\BatchStatusEnum;
use App\Models\Batch;
use App\Models\Feeding;
use App\Models\Harvest;
use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ReportService
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
    ) {}

    public function pondReport(?string $status = null): Collection
    {
        $query = Pond::query();
        if ($status) {
            $query->where('status', $status);
        }
        return $query->orderBy('code')->get()->map(fn (Pond $p) => [
            'id' => $p->id,
            'code' => $p->code,
            'name' => $p->name,
            'pond_type' => $p->pond_type,
            'capacity' => $p->capacity,
            'status' => $p->status,
            'location' => $p->location,
        ]);
    }

    public function batchReport(?string $status = null): Collection
    {
        $query = Batch::query();
        if ($status) {
            $query->where('status', $status);
        }
        $batches = $query->orderByDesc('seed_date')->get();
        return $batches->map(fn (Batch $b) => [
            'id' => $b->id,
            'code' => $b->code,
            'name' => $b->name,
            'seed_date' => $b->seed_date?->format('Y-m-d'),
            'total_seed' => $b->total_seed,
            'fish_type' => $b->fish_type,
            'status' => $b->status,
        ]);
    }

    public function feedingReport(?string $from = null, ?string $to = null): Collection
    {
        $query = Feeding::with(['batch', 'pond', 'user']);
        if ($from) {
            $query->whereDate('feeding_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('feeding_date', '<=', $to);
        }
        return $query->orderByDesc('feeding_date')->limit(500)->get()->map(fn (Feeding $f) => [
            'id' => $f->id,
            'feeding_date' => $f->feeding_date?->format('Y-m-d'),
            'session' => $f->session,
            'batch' => $f->batch?->code,
            'pond' => $f->pond?->name,
            'user' => $f->user?->name,
            'feed_qty_kg' => (float) $f->feed_qty_kg,
            'photo_url' => $f->photo_url,
            'latitude' => $f->latitude,
            'longitude' => $f->longitude,
        ]);
    }

    public function harvestReport(?string $from = null, ?string $to = null): Collection
    {
        $query = Harvest::with(['batch', 'pond']);
        if ($from) {
            $query->whereDate('harvest_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('harvest_date', '<=', $to);
        }
        return $query->orderByDesc('harvest_date')->get()->map(fn (Harvest $h) => [
            'id' => $h->id,
            'code' => $h->code,
            'harvest_date' => $h->harvest_date?->format('Y-m-d'),
            'batch' => $h->batch?->code,
            'pond' => $h->pond?->name,
            'harvest_qty_kg' => (float) $h->harvest_qty_kg,
            'price_per_kg' => (float) $h->price_per_kg,
            'total_sales' => (float) $h->total_sales,
        ]);
    }

    public function productivityReport(): array
    {
        return $this->analyticsService->perBatch()->toArray();
    }

    public function summary(): array
    {
        return [
            'ponds' => Pond::count(),
            'activePonds' => Pond::where('status', 'ACTIVE')->count(),
            'batches' => Batch::count(),
            'activeBatches' => Batch::where('status', BatchStatusEnum::ACTIVE->value)->count(),
            'completedBatches' => Batch::where('status', BatchStatusEnum::HARVEST_COMPLETED->value)->count(),
            'totalSeed' => (int) Batch::sum('total_seed'),
            'overview' => $this->analyticsService->overview(),
        ];
    }
}
