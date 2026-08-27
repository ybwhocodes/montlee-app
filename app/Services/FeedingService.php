<?php

namespace App\Services;

use App\Models\Feeding;
use App\Repositories\Contracts\FeedingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class FeedingService extends BaseService
{
    public function __construct(FeedingRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function paginateWithRelations(int $perPage = 10, array $filters = [])
    {
        return $this->repository->paginateWithRelations($perPage, $filters);
    }

    public function getTodayFeedings(): Collection
    {
        return $this->repository->getTodayFeedings();
    }

    public function create(array $data): Feeding
    {
        if (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
            $path = $data['photo']->store('feedings', 'public');
            $data['photo_url'] = Storage::url($path);
        }

        return $this->repository->create($data);
    }

    public function update(\Illuminate\Database\Eloquent\Model $model, array $data): \Illuminate\Database\Eloquent\Model
    {
        if (isset($data['photo']) && $data['photo'] instanceof \Illuminate\Http\UploadedFile) {
            if ($model->photo_url) {
                $oldPath = str_replace('/storage/', '', $model->photo_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $data['photo']->store('feedings', 'public');
            $data['photo_url'] = Storage::url($path);
        }

        return $this->repository->update($model, $data);
    }
}
