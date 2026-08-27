<?php

namespace App\Services;

use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Enums\PondStatusEnum;
use App\Models\Batch;
use App\Models\BatchPond;
use App\Models\Harvest;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Repositories\Contracts\HarvestRepositoryInterface;
use App\Repositories\Contracts\PondRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HarvestService extends BaseService
{
    public function __construct(
        HarvestRepositoryInterface $repository,
        private readonly PondRepositoryInterface $pondRepository,
        private readonly BatchRepositoryInterface $batchRepository,
        private readonly NotificationService $notificationService,
    ) {
        parent::__construct($repository);
    }

    public function generateCode(): string
    {
        return $this->repository->getNextCode();
    }

    public function paginateWithRelations(int $perPage = 10, array $filters = [])
    {
        return $this->repository->paginateWithRelations($perPage, $filters);
    }

    public function create(array $data): Harvest
    {
        $data['user_id'] ??= auth()->id();

        if (empty($data['code'])) {
            $data['code'] = $this->generateCode();
        }

        // Handle multi-photo upload
        if (isset($data['photos']) && is_array($data['photos'])) {
            $photoUrls = [];
            foreach ($data['photos'] as $photo) {
                if ($photo instanceof \Illuminate\Http\UploadedFile) {
                    $path = $photo->store('harvests', 'public');
                    $photoUrls[] = Storage::url($path);
                } else if (is_string($photo)) {
                    $photoUrls[] = $photo;
                }
            }
            $data['photos'] = $photoUrls;
        } elseif (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
            // Legacy single photo support
            $path = $data['photo']->store('harvests', 'public');
            $data['photo_url'] = Storage::url($path);
            $data['photos'] = [$data['photo_url']]; // Also store in new field for compatibility
        }

        return DB::transaction(function () use ($data): Harvest {
            $harvest = $this->repository->create($data);

            $batchPond = BatchPond::where('batch_id', $data['batch_id'])
                ->where('pond_id', $data['pond_id'])
                ->first();

            if ($batchPond) {
                $batchPond->update(['status' => BatchPondStatusEnum::COMPLETED->value]);

                $pond = $this->pondRepository->find((int) $data['pond_id']);
                if ($pond) {
                    $this->pondRepository->update($pond, [
                        'status' => PondStatusEnum::EMPTY->value,
                    ]);
                }
            }

            $this->updateBatchStatus($data['batch_id']);

            $this->notificationService->notifyHarvestCompleted(
                (int) $data['user_id'],
                $harvest->code,
                (int) $data['batch_id'],
            );

            return $harvest->load(['batch', 'pond', 'user']);
        });
    }

    public function update(Model $model, array $data): Model
    {
        // Handle multi-photo upload on update
        if (isset($data['photos']) && is_array($data['photos'])) {
            $photoUrls = [];
            foreach ($data['photos'] as $photo) {
                if ($photo instanceof \Illuminate\Http\UploadedFile) {
                    // Delete old photos if replacing
                    if ($model->photos) {
                        foreach ($model->photos as $oldUrl) {
                            $oldPath = str_replace('/storage/', '', $oldUrl);
                            Storage::disk('public')->delete($oldPath);
                        }
                    }
                    $path = $photo->store('harvests', 'public');
                    $photoUrls[] = Storage::url($path);
                } else if (is_string($photo)) {
                    $photoUrls[] = $photo;
                }
            }
            $data['photos'] = $photoUrls;
        } elseif (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
            // Legacy single photo support
            if ($model->photo_url) {
                $oldPath = str_replace('/storage/', '', $model->photo_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $data['photo']->store('harvests', 'public');
            $data['photos'] = [Storage::url($path)];
        }

        $this->repository->update($model, $data);

        return $model->fresh(['batch', 'pond', 'user']);
    }

    public function delete(Model $model): bool
    {
        return DB::transaction(function () use ($model): bool {
            $batchId = $model->batch_id;
            $pondId = $model->pond_id;

            $result = $this->repository->delete($model);

            $batchPond = BatchPond::where('batch_id', $batchId)
                ->where('pond_id', $pondId)
                ->first();

            if ($batchPond) {
                $batchPond->update(['status' => BatchPondStatusEnum::ACTIVE->value]);

                $pond = $this->pondRepository->find($pondId);
                if ($pond) {
                    $this->pondRepository->update($pond, [
                        'status' => PondStatusEnum::ACTIVE->value,
                    ]);
                }
            }

            $this->updateBatchStatus($batchId);

            return $result;
        });
    }

    private function updateBatchStatus(int $batchId): void
    {
        $batch = $this->batchRepository->find($batchId);
        if (!$batch) {
            return;
        }

        $totalPonds = BatchPond::where('batch_id', $batchId)->count();
        $completedPonds = BatchPond::where('batch_id', $batchId)
            ->where('status', BatchPondStatusEnum::COMPLETED->value)
            ->count();

        if ($totalPonds === 0) {
            return;
        }

        if ($completedPonds === $totalPonds) {
            $this->batchRepository->update($batch, [
                'status' => BatchStatusEnum::HARVEST_COMPLETED->value,
            ]);
        } else {
            $this->batchRepository->update($batch, [
                'status' => BatchStatusEnum::HARVEST_PARTIAL->value,
            ]);
        }
    }
}
