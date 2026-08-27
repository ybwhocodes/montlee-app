<?php

namespace App\Http\Controllers;

use App\Enums\ActivityModuleEnum;
use App\Http\Requests\Batch\StoreBatchRequest;
use App\Http\Requests\Batch\UpdateBatchRequest;
use App\Models\Batch;
use App\Services\ActivityLogService;
use App\Services\BatchService;
use App\Services\PondService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BatchController extends Controller
{
    public function __construct(
        private BatchService $batchService,
        private PondService $pondService,
        private ActivityLogService $activityLogService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Batch::class);

        $batches  = $this->batchService->paginateWithPonds(10);
        $nextCode = $this->batchService->generateCode();
        $ponds    = $this->pondService->getEmptyPonds();

        return Inertia::render('Batches/Index', [
            'batches'  => $batches,
            'nextCode' => $nextCode,
            'ponds'    => $ponds,
        ]);
    }

    public function store(StoreBatchRequest $request): RedirectResponse
    {
        $this->authorize('create', Batch::class);

        $batch = $this->batchService->create($request->validated());
        $this->activityLogService->logCreate(ActivityModuleEnum::BATCH, $batch, $request);

        return redirect()->route('batches.index')
            ->with('success', 'Batch berhasil dibuat.');
    }

    public function update(UpdateBatchRequest $request, Batch $batch): RedirectResponse
    {
        $this->authorize('update', $batch);

        $before = $batch->getAttributes();
        $updated = $this->batchService->update($batch, $request->validated());
        $this->activityLogService->logUpdate(ActivityModuleEnum::BATCH, $updated, $before, $request);

        return redirect()->route('batches.index')
            ->with('success', 'Batch berhasil diupdate.');
    }

    public function destroy(Batch $batch): RedirectResponse
    {
        $this->authorize('delete', $batch);

        $this->activityLogService->logDelete(ActivityModuleEnum::BATCH, $batch, request());
        $this->batchService->delete($batch);

        return redirect()->route('batches.index')
            ->with('success', 'Batch berhasil dihapus.');
    }
}
