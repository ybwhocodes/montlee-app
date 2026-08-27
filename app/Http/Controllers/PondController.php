<?php

namespace App\Http\Controllers;

use App\Enums\ActivityModuleEnum;
use App\Http\Requests\Pond\StorePondRequest;
use App\Http\Requests\Pond\UpdatePondRequest;
use App\Models\Pond;
use App\Services\ActivityLogService;
use App\Services\PondService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PondController extends Controller
{
    public function __construct(
        private PondService $pondService,
        private ActivityLogService $activityLogService,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', Pond::class);

        $ponds = $this->pondService->paginate(10);
        $nextCode = $this->pondService->generateCode();

        return Inertia::render('Ponds/Index', [
            'ponds' => $ponds,
            'nextCode' => $nextCode,
        ]);
    }

    public function store(StorePondRequest $request): RedirectResponse
    {
        $this->authorize('create', Pond::class);

        $pond = $this->pondService->create($request->validated());
        $this->activityLogService->logCreate(ActivityModuleEnum::POND, $pond, $request);

        return redirect()->route('ponds.index')->with('success', 'Kolam berhasil dibuat.');
    }

    public function update(UpdatePondRequest $request, Pond $pond): RedirectResponse
    {
        $this->authorize('update', $pond);

        $before = $pond->getAttributes();
        $updated = $this->pondService->update($pond, $request->validated());
        $this->activityLogService->logUpdate(ActivityModuleEnum::POND, $updated, $before, $request);

        return redirect()->route('ponds.index')->with('success', 'Kolam berhasil diupdate.');
    }

    public function destroy(Pond $pond): RedirectResponse
    {
        $this->authorize('delete', $pond);

        $this->activityLogService->logDelete(ActivityModuleEnum::POND, $pond, request());
        $this->pondService->delete($pond);

        return redirect()->route('ponds.index')->with('success', 'Kolam berhasil dihapus.');
    }
}
