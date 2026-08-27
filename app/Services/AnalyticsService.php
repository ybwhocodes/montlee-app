<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Feeding;
use App\Models\Harvest;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Repositories\Contracts\FeedingRepositoryInterface;
use App\Repositories\Contracts\HarvestRepositoryInterface;
use Illuminate\Support\Collection;

class AnalyticsService
{
    public function __construct(
        private readonly BatchRepositoryInterface $batchRepository,
        private readonly FeedingRepositoryInterface $feedingRepository,
        private readonly HarvestRepositoryInterface $harvestRepository,
    ) {}

    public function overview(): array
    {
        $totalSeed = (float) Batch::sum('total_seed');
        $totalFeedKg = (float) Feeding::sum('feed_qty_kg');
        $totalHarvestKg = (float) Harvest::sum('harvest_qty_kg');
        $totalRevenue = (float) Harvest::sum('total_sales');

        $fcr = $this->safeDiv($totalFeedKg, $totalHarvestKg);
        $productivity = $this->safeDiv($totalHarvestKg * 1000, $totalSeed);

        return [
            'totalSeed' => $totalSeed,
            'totalFeedKg' => $totalFeedKg,
            'totalHarvestKg' => $totalHarvestKg,
            'totalRevenue' => $totalRevenue,
            'survivalRate' => null, // tidak ada data mortalitas
            'productivity' => round($productivity, 2),
            'fcr' => round($fcr, 2),
            'profit' => null, // tidak ada data biaya operasional
        ];
    }

    public function perBatch(): Collection
    {
        return Batch::orderByDesc('id')->get()->map(function (Batch $batch) {
            $totalSeed = (float) $batch->total_seed;
            $totalFeedKg = (float) Feeding::where('batch_id', $batch->id)->sum('feed_qty_kg');
            $totalHarvestKg = (float) Harvest::where('batch_id', $batch->id)->sum('harvest_qty_kg');
            $totalRevenue = (float) Harvest::where('batch_id', $batch->id)->sum('total_sales');

            $fcr = $this->safeDiv($totalFeedKg, $totalHarvestKg);
            $productivity = $this->safeDiv($totalHarvestKg * 1000, $totalSeed);

            return [
                'id' => $batch->id,
                'code' => $batch->code,
                'name' => $batch->name,
                'status' => $batch->status,
                'total_seed' => $totalSeed,
                'total_feed_kg' => round($totalFeedKg, 2),
                'total_harvest_kg' => round($totalHarvestKg, 2),
                'total_revenue' => round($totalRevenue, 2),
                'survival_rate' => null, // tidak ada data mortalitas
                'productivity' => round($productivity, 2),
                'fcr' => round($fcr, 2),
                'profit' => null, // tidak ada data biaya operasional
            ];
        });
    }

    public function monthlyHarvest(int $months = 6): Collection
    {
        $data = collect();
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $amount = (float) Harvest::whereYear('harvest_date', $date->year)
                ->whereMonth('harvest_date', $date->month)
                ->sum('total_sales');
            $data->push([
                'month' => $date->format('M Y'),
                'amount' => $amount,
            ]);
        }
        return $data;
    }

    public function dailyActivity(int $days = 7): Collection
    {
        $data = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            
            $feed = (float) Feeding::whereDate('feeding_date', $date->toDateString())->sum('feed_qty_kg');
            $harvest = (float) Harvest::whereDate('harvest_date', $date->toDateString())->sum('harvest_qty_kg');
            
            $data->push([
                'date' => $date->format('d M'),
                'fullDate' => $date->toDateString(),
                'feed' => $feed,
                'harvest' => $harvest,
                'mortality' => 0, // selalu 0 karena tidak ada data
            ]);
        }
        return $data;
    }
    
    public function monthlyActivity(int $months = 6): Collection
    {
        $data = collect();
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            
            $feed = (float) Feeding::whereYear('feeding_date', $date->year)
                ->whereMonth('feeding_date', $date->month)
                ->sum('feed_qty_kg');
                
            $harvest = (float) Harvest::whereYear('harvest_date', $date->year)
                ->whereMonth('harvest_date', $date->month)
                ->sum('harvest_qty_kg');
                
            $data->push([
                'month' => $date->format('M Y'),
                'fullMonth' => $date->format('Y-m'),
                'feed' => $feed,
                'harvest' => $harvest,
                'mortality' => 0, // selalu 0 karena tidak ada data
            ]);
        }
        return $data;
    }

    private function safePercent(float|int $numerator, float|int $denominator): float
    {
        if ($denominator <= 0) {
            return 0.0;
        }
        return ($numerator / $denominator) * 100;
    }

    private function safeDiv(float|int $numerator, float|int $denominator): float
    {
        if ($denominator <= 0) {
            return 0.0;
        }
        return $numerator / $denominator;
    }
}
