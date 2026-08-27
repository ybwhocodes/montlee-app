<?php

namespace App\Http\Controllers;

use App\Enums\NotificationTypeEnum;
use App\Enums\UserRoleEnum;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function index(Request $request): Response
    {
        $perPage = (int) $request->input('perPage', 10);
        $type = $request->input('type');
        $unreadOnly = $request->boolean('unread_only');

        $userId = $request->user()->id;
        $notifications = $this->notificationService->paginateForUser($userId, $type, $unreadOnly, $perPage);
        $stats = $this->notificationService->getStatsForUser($userId);

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
            'stats' => $stats,
            'filters' => [
                'type' => $type,
                'unread_only' => $unreadOnly,
            ],
            'types' => collect(NotificationTypeEnum::cases())->map(fn ($t) => [
                'value' => $t->value,
                'label' => $t->label(),
            ])->all(),
        ]);
    }

    public function unreadCount(Request $request): \Illuminate\Http\JsonResponse
    {
        $count = $this->notificationService->getUnreadCount($request->user()->id);

        return response()->json(['unread' => $count]);
    }

    public function latest(Request $request): \Illuminate\Http\JsonResponse
    {
        $userId = $request->user()->id;
        $unread = $this->notificationService->getUnreadCount($userId);
        $items = $this->notificationService->getLatestForUser($userId, 5);

        return response()->json([
            'unread' => $unread,
            'items' => $items,
        ]);
    }

    public function markAsRead(Request $request, Notification $notification): RedirectResponse
    {
        $this->authorize('markAsRead', $notification);

        $this->notificationService->markAsRead($notification->id, $request->user()->id);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $this->authorize('markAllAsRead', Notification::class);

        $count = $this->notificationService->markAllAsRead($request->user()->id);

        return back()->with('success', "{$count} notifikasi ditandai sudah dibaca.");
    }

    public function destroy(Request $request, Notification $notification): RedirectResponse
    {
        $this->authorize('delete', $notification);

        $this->notificationService->destroy($notification->id, $request->user()->id);

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}

