<?php

namespace App\Repositories\Eloquent;

use App\Models\Notification;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface
{
    public function __construct() { parent::__construct(new Notification); }

    public function paginateForUser(int $userId, ?string $type, ?bool $unreadOnly, int $perPage = 10)
    {
        return $this->buildQuery($userId, $type, $unreadOnly)
            ->with(['batch'])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->model->forUser($userId)->unread()->count();
    }

    public function getStatsForUser(int $userId): array
    {
        $base = $this->model->forUser($userId);

        return [
            'total' => (clone $base)->count(),
            'unread' => (clone $base)->unread()->count(),
            'today' => (clone $base)->whereDate('created_at', Carbon::today())->count(),
            'this_week' => (clone $base)->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
        ];
    }

    public function getLatestForUser(int $userId, int $limit = 5)
    {
        return $this->model->forUser($userId)
            ->with(['batch'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function markAsRead(int $notificationId, int $userId): bool
    {
        $notification = $this->model->forUser($userId)->find($notificationId);

        if (! $notification) {
            return false;
        }

        if ($notification->is_read) {
            return true;
        }

        $notification->update([
            'is_read' => true,
            'read_at' => Carbon::now(),
        ]);

        return true;
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->model->forUser($userId)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => Carbon::now(),
            ]);
    }

    public function notificationExistsForUser(int $userId, string $type, string $title, ?int $batchId = null): bool
    {
        return $this->model
            ->forUser($userId)
            ->where('type', $type)
            ->where('title', $title)
            ->where('batch_id', $batchId)
            ->whereDate('created_at', Carbon::today())
            ->exists();
    }

    protected function buildQuery(int $userId, ?string $type, ?bool $unreadOnly): Builder
    {
        $query = $this->model->forUser($userId);

        if ($type) {
            $query->where('type', $type);
        }

        if ($unreadOnly) {
            $query->unread();
        }

        return $query;
    }
}
