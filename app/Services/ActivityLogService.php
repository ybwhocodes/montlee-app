<?php

namespace App\Services;

use App\Enums\ActivityActionEnum;
use App\Enums\ActivityModuleEnum;
use App\Models\ActivityLog;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService extends BaseService
{
    public function __construct(ActivityLogRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function log(
        ActivityModuleEnum $module,
        ActivityActionEnum $action,
        ?int $referenceId = null,
        ?array $payload = null,
        ?Request $request = null,
    ): ActivityLog {
        $userId = $request?->user()?->id ?? auth()->id();
        $ip = $request?->ip();
        $ua = $request?->userAgent();
        $ua = $ua ? mb_substr($ua, 0, 500) : null;

        return $this->repository->create([
            'user_id' => $userId,
            'module' => $module->value,
            'action' => $action->value,
            'reference_id' => $referenceId,
            'payload' => $payload,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'created_at' => now(),
        ]);
    }

    public function logCreate(ActivityModuleEnum $module, Model $model, ?Request $request = null): ActivityLog
    {
        return $this->log($module, ActivityActionEnum::CREATE, $model->getKey(), [
            'attributes' => $model->getAttributes(),
        ], $request);
    }

    public function logUpdate(ActivityModuleEnum $module, Model $model, array $before, ?Request $request = null): ActivityLog
    {
        $after = $model->getAttributes();

        return $this->log($module, ActivityActionEnum::UPDATE, $model->getKey(), [
            'before' => $before,
            'after' => $after,
            'changed' => array_keys(array_diff_assoc($after, $before)),
        ], $request);
    }

    public function logDelete(ActivityModuleEnum $module, Model $model, ?Request $request = null): ActivityLog
    {
        return $this->log($module, ActivityActionEnum::DELETE, $model->getKey(), [
            'attributes' => $model->getAttributes(),
        ], $request);
    }

    public function logLogin(int $userId, ?Request $request = null): ActivityLog
    {
        return $this->log(ActivityModuleEnum::AUTH, ActivityActionEnum::LOGIN, $userId, null, $request);
    }

    public function logLogout(int $userId, ?Request $request = null): ActivityLog
    {
        return $this->log(ActivityModuleEnum::AUTH, ActivityActionEnum::LOGOUT, $userId, null, $request);
    }

    public function paginateWithFilters(array $filters, int $perPage = 15)
    {
        return $this->repository->paginateWithFilters($filters, $perPage);
    }

    public function getModuleOptions(): array
    {
        return $this->repository->getModuleOptions();
    }

    public function getActionOptions(): array
    {
        return $this->repository->getActionOptions();
    }
}
