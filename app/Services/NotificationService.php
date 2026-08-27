<?php

namespace App\Services;

use App\Enums\NotificationTypeEnum;
use App\Models\Notification;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class NotificationService extends BaseService
{
    public function __construct(
        NotificationRepositoryInterface $repository,
        protected UserRepositoryInterface $userRepository,
    ) {
        parent::__construct($repository);
    }

    public function paginateForUser(int $userId, ?string $type, ?bool $unreadOnly, int $perPage = 10)
    {
        return $this->repository->paginateForUser($userId, $type, $unreadOnly, $perPage);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->repository->getUnreadCount($userId);
    }

    public function getStatsForUser(int $userId): array
    {
        return $this->repository->getStatsForUser($userId);
    }

    public function getLatestForUser(int $userId, int $limit = 5)
    {
        return $this->repository->getLatestForUser($userId, $limit);
    }

    public function markAsRead(int $notificationId, int $userId): bool
    {
        return $this->repository->markAsRead($notificationId, $userId);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->repository->markAllAsRead($userId);
    }

    public function destroy(int $notificationId, int $userId): bool
    {
        $notification = $this->repository->find($notificationId);

        if (! $notification) {
            return false;
        }

        return $this->repository->delete($notification);
    }

    public function create(array $data): Notification
    {
        $data['is_read'] = $data['is_read'] ?? false;

        return $this->repository->create($data);
    }

    public function createForRole(string $roleName, array $payload): int
    {
        $users = $this->userRepository->getUsersByRoleName($roleName);

        $count = 0;
        foreach ($users as $user) {
            $payload['user_id'] = $user->id;
            $this->repository->create($payload);
            $count++;
        }

        return $count;
    }

    public function createForPetugas(array $payload): int
    {
        return $this->createForRole('Petugas', $payload);
    }

    public function createForSupervisor(array $payload): int
    {
        return $this->createForRole('Supervisor', $payload);
    }

    public function createForOwner(array $payload): int
    {
        return $this->createForRole('Owner', $payload);
    }

    public function notificationExistsForUser(int $userId, string $type, string $title, ?int $batchId = null): bool
    {
        return $this->repository->notificationExistsForUser($userId, $type, $title, $batchId);
    }

    public function notifyFeedingMissed(int $userId, string $session, int $batchId): void
    {
        $title = "Pakan {$session} belum dilakukan";

        if ($this->notificationExistsForUser($userId, NotificationTypeEnum::FEEDING->value, $title, $batchId)) {
            return;
        }

        $this->repository->create([
            'user_id' => $userId,
            'batch_id' => $batchId,
            'title' => $title,
            'description' => "Pemberian pakan sesi {$session} hari ini belum tercatat. Harap segera lakukan pencatatan.",
            'type' => NotificationTypeEnum::FEEDING->value,
            'is_read' => false,
        ]);
    }

    public function notifyHarvestReady(int $batchId, string $batchCode): void
    {
        $title = "Batch {$batchCode} mendekati umur panen";

        $this->repository->create([
            'user_id' => null,
            'batch_id' => $batchId,
            'title' => $title,
            'description' => "Batch {$batchCode} telah mencapai umur panen optimal. Segera lakukan panen parsial atau penuh.",
            'type' => NotificationTypeEnum::HARVEST->value,
            'is_read' => false,
        ]);
    }

    public function notifyPondMaintenance(int $pondId, string $pondCode, int $daysInMaintenance): void
    {
        $title = "Kolam {$pondCode} butuh perhatian";

        $this->repository->create([
            'user_id' => null,
            'batch_id' => null,
            'title' => $title,
            'description' => "Kolam {$pondCode} sudah dalam status MAINTENANCE selama {$daysInMaintenance} hari. Periksa kondisi kolam.",
            'type' => NotificationTypeEnum::ALERT->value,
            'is_read' => false,
        ]);
    }

    public function notifyHarvestCompleted(int $userId, string $harvestCode, int $batchId): void
    {
        $this->repository->create([
            'user_id' => $userId,
            'batch_id' => $batchId,
            'title' => "Panen {$harvestCode} selesai dicatat",
            'description' => "Data panen telah berhasil dicatat. Batch dan kolam telah diperbarui.",
            'type' => NotificationTypeEnum::SYSTEM->value,
            'is_read' => false,
        ]);
    }
}
