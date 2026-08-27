<?php

namespace App\Repositories\Contracts;

interface NotificationRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateForUser(int $userId, ?string $type, ?bool $unreadOnly, int $perPage = 10);

    public function getUnreadCount(int $userId): int;

    public function getStatsForUser(int $userId): array;

    public function getLatestForUser(int $userId, int $limit = 5);

    public function markAsRead(int $notificationId, int $userId): bool;

    public function markAllAsRead(int $userId): int;

    public function notificationExistsForUser(int $userId, string $type, string $title, ?int $batchId = null): bool;
}
