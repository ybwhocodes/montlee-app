<?php

namespace App\Http\Controllers;

use App\Enums\ActivityModuleEnum;
use App\Http\Requests\Feeding\StoreFeedingRequest;
use App\Http\Requests\Feeding\UpdateFeedingRequest;
use App\Models\Feeding;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Services\ActivityLogService;
use App\Services\FeedingService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FeedingController extends Controller
{
    public function __construct(
        private FeedingService $feedingService,
        private BatchRepositoryInterface $batchRepository,
        private ActivityLogService $activityLogService,
    ) {}

    public function index(\Illuminate\Http\Request $request): Response
    {
        $this->authorize('viewAny', Feeding::class);

        $filters = $request->only(['date_from', 'date_to']);

        return Inertia::render('Feedings/Index', [
            'feedings'    => $this->feedingService->paginateWithRelations(10, $filters),
            'assignments' => $this->batchRepository->getActivePondAssignments(),
            'filters'     => $filters,
        ]);
    }

    public function store(StoreFeedingRequest $request): RedirectResponse
    {
        $this->authorize('create', Feeding::class);

        $feeding = $this->feedingService->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        $this->activityLogService->logCreate(ActivityModuleEnum::FEEDING, $feeding, $request);

        return redirect()->route('feedings.index')->with('success', 'Feeding berhasil dicatat.');
    }

    public function update(UpdateFeedingRequest $request, Feeding $feeding): RedirectResponse
    {
        $this->authorize('update', $feeding);

        $before = $feeding->getAttributes();
        $updated = $this->feedingService->update($feeding, $request->validated());

        $this->activityLogService->logUpdate(ActivityModuleEnum::FEEDING, $updated, $before, $request);

        return redirect()->route('feedings.index')->with('success', 'Feeding berhasil diupdate.');
    }

    public function destroy(Feeding $feeding): RedirectResponse
    {
        $this->authorize('delete', $feeding);

        $this->activityLogService->logDelete(ActivityModuleEnum::FEEDING, $feeding, request());
        $this->feedingService->delete($feeding);

        return redirect()->route('feedings.index')->with('success', 'Feeding berhasil dihapus.');
    }
}
