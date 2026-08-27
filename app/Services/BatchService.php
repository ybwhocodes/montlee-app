<?php

namespace App\Services;

use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Enums\PondStatusEnum;
use App\Models\Batch;
use App\Models\BatchPond;
use App\Repositories\Contracts\BatchRepositoryInterface;
use App\Repositories\Contracts\PondRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BatchService extends BaseService
{
    public function __construct(
        BatchRepositoryInterface $repository,
        private readonly PondRepositoryInterface $pondRepository,
    ) {
        parent::__construct($repository);
    }

    public function generateCode(): string
    {
        return $this->repository->getNextCode();
    }

    public function getActiveBatches(): Collection
    {
        return $this->repository->getActiveBatches();
    }

    public function paginateWithPonds(int $perPage = 10)
    {
        return $this->repository->paginateWithPonds($perPage);
    }

    public function create(array $data): Batch
    {
        if (empty($data['code'])) {
            $data['code'] = $this->generateCode();
        }

        $pondIds = $data['pond_ids'] ?? [];
        $seedQty = $data['seed_qty'] ?? [];
        unset($data['pond_ids'], $data['seed_qty']);

        return DB::transaction(function () use ($data, $pondIds, $seedQty): Batch {
            /** @var Batch $batch */
            $batch = $this->repository->create($data);

            foreach ($pondIds as $index => $pondId) {
                BatchPond::create([
                    'batch_id' => $batch->id,
                    'pond_id'  => $pondId,
                    'seed_qty' => $seedQty[$index] ?? 0,
                    'status'   => BatchPondStatusEnum::ACTIVE->value,
                ]);

                $pond = $this->pondRepository->find((int) $pondId);
                if ($pond) {
                    $this->pondRepository->update($pond, [
                        'status' => PondStatusEnum::ACTIVE->value,
                    ]);
                }
            }

            return $batch->load('batchPonds.pond');
        });
    }

    public function update(Model $model, array $data): Model
    {
        unset($data['pond_ids'], $data['seed_qty']);

        $this->repository->update($model, $data);

        return $model->fresh('batchPonds.pond');
    }

    public function cancelBatch(Batch $batch): Batch
    {
        return DB::transaction(function () use ($batch): Batch {
            foreach ($batch->batchPonds as $batchPond) {
                $batchPond->update(['status' => BatchPondStatusEnum::COMPLETED->value]);

                $pond = $this->pondRepository->find($batchPond->pond_id);
                if ($pond) {
                    $this->pondRepository->update($pond, [
                        'status' => PondStatusEnum::EMPTY->value,
                    ]);
                }
            }

            $this->repository->update($batch, [
                'status' => BatchStatusEnum::CANCELLED->value,
            ]);

            return $batch->fresh();
        });
    }
}
