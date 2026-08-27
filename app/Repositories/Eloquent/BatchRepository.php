<?php

namespace App\Repositories\Eloquent;

use App\Enums\BatchPondStatusEnum;
use App\Enums\BatchStatusEnum;
use App\Models\Batch;
use App\Models\BatchPond;
use App\Repositories\Contracts\BatchRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BatchRepository extends BaseRepository implements BatchRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Batch);
    }

    public function getNextCode(): string
    {
        $codes = $this->model->withTrashed()
            ->where('code', 'like', 'BT-%')
            ->pluck('code');

        $maxNumber = 0;
        foreach ($codes as $code) {
            $number = (int) substr($code, 3);
            if ($number > $maxNumber) {
                $maxNumber = $number;
            }
        }

        return 'BT-' . str_pad($maxNumber + 1, 3, '0', STR_PAD_LEFT);
    }

    public function getActiveBatches(): Collection
    {
        return $this->model->where('status', 'ACTIVE')->get();
    }

    public function paginateWithPonds(int $perPage = 10)
    {
        return $this->model
            ->with(['batchPonds.pond'])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function getActivePondAssignments(): Collection
    {
        return BatchPond::query()
            ->with(['batch', 'pond'])
            ->where('status', BatchPondStatusEnum::ACTIVE->value)
            ->whereHas('batch', fn ($query) => $query->whereIn('status', [
                BatchStatusEnum::PREPARATION->value,
                BatchStatusEnum::ACTIVE->value,
            ]))
            ->get();
    }
}
