<?php

namespace App\Repositories\Eloquent;

use App\Models\Harvest;
use App\Repositories\Contracts\HarvestRepositoryInterface;

class HarvestRepository extends BaseRepository implements HarvestRepositoryInterface
{
    public function __construct() { parent::__construct(new Harvest); }

    public function getNextCode(): string
    {
        $codes = $this->model->where('code', 'like', 'HV-%')->pluck('code');
        $maxNumber = 0;
        foreach ($codes as $code) {
            $number = (int) substr($code, 3);
            if ($number > $maxNumber) $maxNumber = $number;
        }
        return 'HV-' . str_pad($maxNumber + 1, 3, '0', STR_PAD_LEFT);
    }

    public function paginateWithRelations(int $perPage = 10, array $filters = [])
    {
        $query = $this->model->with(['batch', 'pond', 'user']);
            
        if (!empty($filters['date_from'])) {
            $query->whereDate('harvest_date', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->whereDate('harvest_date', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('harvest_date')->paginate($perPage);
    }
}
