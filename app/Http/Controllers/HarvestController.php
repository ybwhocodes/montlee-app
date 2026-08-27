<?php

namespace App\Http\Controllers;

use App\Enums\ActivityModuleEnum;
use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Http\Requests\Harvest\StoreHarvestRequest;
use App\Http\Requests\Harvest\UpdateHarvestRequest;
use App\Models\BatchPond;
use App\Models\Harvest;
use App\Services\ActivityLogService;
use App\Services\HarvestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HarvestController extends Controller
{
    public function __construct(
        private readonly HarvestService $harvestService,
        private readonly ActivityLogService $activityLogService,
    ) {}

    public function index(Request $request): Response
    {
        $perPage = (int) $request->input('perPage', 10);
        $filters = $request->only(['date_from', 'date_to']);
        
        $harvests = $this->harvestService->paginateWithRelations($perPage, $filters);

        $stats = [
            'totalHarvests' => $this->harvestService->all()->count(),
            'totalQuantity' => (float) $this->harvestService->all()->sum('harvest_qty_kg'),
            'totalSales' => (float) $this->harvestService->all()->sum('total_sales'),
            'avgPrice' => (float) $this->harvestService->all()->avg('price_per_kg'),
        ];

        $assignments = BatchPond::with(['batch', 'pond'])
            ->whereIn('status', [BatchPondStatusEnum::ACTIVE->value, BatchPondStatusEnum::HARVEST_PARTIAL->value])
            ->whereHas('batch', fn ($q) => $q->whereIn('status', [BatchStatusEnum::ACTIVE->value, BatchStatusEnum::HARVEST_PARTIAL->value]))
            ->get()
            ->map(fn ($bp) => [
                'id' => $bp->id,
                'batch_id' => $bp->batch_id,
                'pond_id' => $bp->pond_id,
                'seed_qty' => $bp->seed_qty,
                'status' => $bp->status,
                'batch' => $bp->batch,
                'pond' => $bp->pond,
            ]);

        return Inertia::render('Harvests/Index', [
            'harvests' => $harvests,
            'stats' => $stats,
            'assignments' => $assignments,
            'filters' => $filters,
        ]);
    }

    public function store(StoreHarvestRequest $request): RedirectResponse
    {
        $this->authorize('create', Harvest::class);

        $harvest = $this->harvestService->create($request->validated());
        $this->activityLogService->logCreate(ActivityModuleEnum::HARVEST, $harvest, $request);

        return redirect()->route('harvests.index')
            ->with('success', 'Data panen berhasil ditambahkan.');
    }

    public function update(UpdateHarvestRequest $request, Harvest $harvest): RedirectResponse
    {
        $this->authorize('update', $harvest);

        $before = $harvest->getAttributes();
        $updated = $this->harvestService->update($harvest, $request->validated());
        $this->activityLogService->logUpdate(ActivityModuleEnum::HARVEST, $updated, $before, $request);

        return redirect()->route('harvests.index')
            ->with('success', 'Data panen berhasil diperbarui.');
    }

    public function destroy(Harvest $harvest): RedirectResponse
    {
        $this->authorize('delete', $harvest);

        $this->activityLogService->logDelete(ActivityModuleEnum::HARVEST, $harvest, request());
        $this->harvestService->delete($harvest);

        return redirect()->route('harvests.index')
            ->with('success', 'Data panen berhasil dihapus.');
    }
}
