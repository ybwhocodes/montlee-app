<?php

namespace Database\Seeders;

use App\Models\BatchPond;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kolam Aktif (6 kolam)
        $pondIds = [];
        for ($i = 1; $i <= 6; $i++) {
            $pond = \App\Models\Pond::factory()->create([
                'code' => 'PL-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'name' => "Kolam A-{$i}",
                'status' => \App\Enums\PondStatusEnum::ACTIVE->value,
                'capacity' => rand(100, 200),
            ]);
            $pondIds[] = $pond->id;
        }

        // 2. Batch aktif (3 batch)
        $batchIds = [];
        for ($i = 1; $i <= 3; $i++) {
            $batch = \App\Models\Batch::factory()->create([
                'code' => 'BAT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'name' => "Bibit Lele {$i}",
                'fish_type' => 'Lele Sangkuriang',
                'seed_date' => now()->subDays(rand(30, 60)),
                'total_seed' => rand(5000, 10000),
                'status' => \App\Enums\BatchStatusEnum::ACTIVE->value,
            ]);
            $batchIds[] = $batch->id;
        }

        // 3. Assignment Batch-Pond (semua kolam digunakan)
        foreach ($pondIds as $index => $pondId) {
            $batchId = $batchIds[$index % count($batchIds)];
            $existingAssignment = BatchPond::where('batch_id', $batchId)->where('pond_id', $pondId)->first();
            
            if (!$existingAssignment) {
                BatchPond::create([
                    'batch_id' => $batchId,
                    'pond_id' => $pondId,
                    'seed_qty' => rand(4000, 8000),
                    'status' => \App\Enums\BatchPondStatusEnum::ACTIVE->value,
                ]);
            }
        }

        // 4. Catat Pakan (Feeding) - setiap kolam 3 hari terakhir
        $petugasUser = \App\Models\User::query()
            ->with('role')
            ->whereHas('role', fn($q) => $q->where('name', 'Petugas'))
            ->first();

        if (!$petugasUser) {
            throw new \Exception("No Petugas user found! Please seed users first.");
        }

        $feedingCount = 0;
        for ($dayOffset = 0; $dayOffset < 3; $dayOffset++) {
            $date = now()->subDays($dayOffset);
            
            foreach ($batchIds as $batchId) {
                // Cari pond assignment untuk batch ini
                $assignment = BatchPond::where('batch_id', $batchId)
                    ->where('status', \App\Enums\BatchPondStatusEnum::ACTIVE->value)
                    ->first();
                
                if (!$assignment) continue;
                
                // Buat 2 feeding per hari (pagi & sore)
                foreach (['MORNING', 'AFTERNOON'] as $session) {
                    $feedQty = round(rand(10, 30) + mt_rand(1, 99) / 100, 2);
                    
                    \App\Models\Feeding::create([
                        'batch_id' => $batchId,
                        'pond_id' => $assignment->pond_id,
                        'user_id' => $petugasUser->id,
                        'feeding_date' => $date->format('Y-m-d'),
                        'feeding_time' => $session === 'MORNING' ? '08:00' : '16:00',
                        'session' => $session,
                        'feed_qty_kg' => $feedQty,
                        'notes' => session($session === 'MORNING' ? 'pagi' : 'sore') . ' - pakan normal',
                    ]);
                    
                    $feedingCount++;
                }
            }
        }

        // 5. Catat Panen (Harvest) - 2 panen dari beberapa kolam
        $ownerUser = \App\Models\User::query()
            ->with('role')
            ->whereHas('role', fn($q) => $q->where('name', 'Owner'))
            ->first();

        if (!$ownerUser) {
            throw new \Exception("No Owner user found!");
        }

        // Panen 1 - minggu lalu
        $harvestDate1 = now()->subDays(7);
        $harvest1 = \App\Models\Harvest::create([
            'code' => 'HVT-' . str_pad(1001, 4, '0', STR_PAD_LEFT),
            'batch_id' => $batchIds[0],
            'pond_id' => $pondIds[0],
            'user_id' => $ownerUser->id,
            'harvest_date' => $harvestDate1->format('Y-m-d'),
            'harvest_qty_kg' => 150,
            'price_per_kg' => 20000,
            'total_sales' => 3000000,
            'notes' => 'Panen awal - ukuran besar',
        ]);

        // Update Batch Pond & Pond status
        $batchPond1 = BatchPond::where('batch_id', $harvest1->batch_id)
            ->where('pond_id', $harvest1->pond_id)
            ->first();
        if ($batchPond1) {
            $batchPond1->update(['status' => \App\Enums\BatchPondStatusEnum::COMPLETED->value]);
        }
        
        $pond1 = \App\Models\Pond::find($harvest1->pond_id);
        if ($pond1) {
            $pond1->update(['status' => \App\Enums\PondStatusEnum::EMPTY->value]);
        }

        // Update batch status
        $batch1 = \App\Models\Batch::find($harvest1->batch_id);
        $completedCount = \App\Models\BatchPond::where('batch_id', $harvest1->batch_id)
            ->where('status', \App\Enums\BatchPondStatusEnum::COMPLETED->value)
            ->count();
        if ($completedCount > 0 && $completedCount < \App\Models\BatchPond::where('batch_id', $harvest1->batch_id)->count()) {
            $batch1->update(['status' => \App\Enums\BatchStatusEnum::HARVEST_PARTIAL->value]);
        } elseif ($completedCount > 0 && $completedCount == \App\Models\BatchPond::where('batch_id', $harvest1->batch_id)->count()) {
            $batch1->update(['status' => \App\Enums\BatchStatusEnum::HARVEST_COMPLETED->value]);
        }

        // Panen 2 - 3 hari lalu
        $harvestDate2 = now()->subDays(3);
        $harvest2 = \App\Models\Harvest::create([
            'code' => 'HVT-' . str_pad(1002, 4, '0', STR_PAD_LEFT),
            'batch_id' => $batchIds[1],
            'pond_id' => $pondIds[1],
            'user_id' => $ownerUser->id,
            'harvest_date' => $harvestDate2->format('Y-m-d'),
            'harvest_qty_kg' => 180,
            'price_per_kg' => 21000,
            'total_sales' => 3780000,
            'notes' => 'Panen kedua - kualitas premium',
        ]);

        // Update status
        $batchPond2 = BatchPond::where('batch_id', $harvest2->batch_id)
            ->where('pond_id', $harvest2->pond_id)
            ->first();
        if ($batchPond2) {
            $batchPond2->update(['status' => \App\Enums\BatchPondStatusEnum::COMPLETED->value]);
        }
        
        $pond2 = \App\Models\Pond::find($harvest2->pond_id);
        if ($pond2) {
            $pond2->update(['status' => \App\Enums\PondStatusEnum::EMPTY->value]);
        }

        // Re-update batch 2 status
        $batch2 = \App\Models\Batch::find($harvest2->batch_id);
        $completedCount2 = \App\Models\BatchPond::where('batch_id', $harvest2->batch_id)
            ->where('status', \App\Enums\BatchPondStatusEnum::COMPLETED->value)
            ->count();
        if ($completedCount2 > 0 && $completedCount2 < \App\Models\BatchPond::where('batch_id', $harvest2->batch_id)->count()) {
            $batch2->update(['status' => \App\Enums\BatchStatusEnum::HARVEST_PARTIAL->value]);
        }

        echo PHP_EOL . "✅ DUMMY DATA CREATED SUCCESSFULLY!" . PHP_EOL . PHP_EOL;
        echo "📊 STATISTICS:" . PHP_EOL;
        echo "   • Kolam: " . \App\Models\Pond::count() . " total (Aktif: " . \App\Models\Pond::where('status', 'ACTIVE')->count() . ")" . PHP_EOL;
        echo "   • Batch: " . \App\Models\Batch::count() . " total (Aktif: " . \App\Models\Batch::where('status', 'ACTIVE')->count() . ", Partial: " . \App\Models\Batch::where('status', 'HARVEST_PARTIAL')->count() . ")" . PHP_EOL;
        echo "   • Feedings: " . \App\Models\Feeding::count() . " catatan pakan" . PHP_EOL;
        echo "   • Harvests: " . \App\Models\Harvest::count() . " catatan panen" . PHP_EOL;
        echo "   • Total Pakan Tercatat: " . number_format(\App\Models\Feeding::sum('feed_qty_kg'), 2) . " kg" . PHP_EOL;
        echo "   • Total Panen: " . number_format(\App\Models\Harvest::sum('harvest_qty_kg'), 2) . " kg" . PHP_EOL;
        echo "   • Total Pendapatan: Rp " . number_format(\App\Models\Harvest::sum('total_sales'), 0, ',', '.') . PHP_EOL;
        echo PHP_EOL;
    }
}
