<?php

namespace App\Repositories\Eloquent;

use App\Enums\ActivityActionEnum;
use App\Enums\ActivityModuleEnum;
use App\Models\ActivityLog;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogRepository extends BaseRepository implements ActivityLogRepositoryInterface
{
    public function __construct() { parent::__construct(new ActivityLog); }

    public function paginateWithFilters(array $filters, int $perPage = 15)
    {
        $query = $this->model->with(['user']);

        if (! empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }

        if (! empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', Carbon::parse($filters['date_from'])->toDateString());
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', Carbon::parse($filters['date_to'])->toDateString());
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    public function getModuleOptions(): array
    {
        return collect(ActivityModuleEnum::cases())->map(fn ($m) => [
            'value' => $m->value,
            'label' => $m->label(),
        ])->all();
    }

    public function getActionOptions(): array
    {
        return collect(ActivityActionEnum::cases())->map(fn ($a) => [
            'value' => $a->value,
            'label' => $a->label(),
        ])->all();
    }
}
