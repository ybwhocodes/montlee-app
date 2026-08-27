<?php

namespace App\Repositories\Eloquent;

use App\Models\Feeding;
use App\Repositories\Contracts\FeedingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class FeedingRepository extends BaseRepository implements FeedingRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new Feeding);
    }

    public function paginateWithRelations(int $perPage = 10, array $filters = [])
    {
        $query = $this->model->with(['batch', 'pond', 'user']);
            
        if (!empty($filters['date_from'])) {
            $query->whereDate('feeding_date', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->whereDate('feeding_date', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('feeding_date')
            ->orderByDesc('feeding_time')
            ->paginate($perPage);
    }

    public function getTodayFeedings(): Collection
    {
        return $this->model
            ->with(['batch', 'pond', 'user'])
            ->whereDate('feeding_date', today())
            ->get();
    }
}
