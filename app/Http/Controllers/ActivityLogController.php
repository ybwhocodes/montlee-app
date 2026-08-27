<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ActivityLogController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', ActivityLog::class);

        $perPage = (int) $request->input('perPage', 15);
        $filters = $request->only(['module', 'action', 'user_id', 'date_from', 'date_to', 'search']);

        $logs = $this->activityLogService->paginateWithFilters($filters, $perPage);

        $stats = [
            'total' => ActivityLog::count(),
            'today' => ActivityLog::whereDate('created_at', today())->count(),
            'this_week' => ActivityLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'unique_users' => ActivityLog::distinct('user_id')->count('user_id'),
        ];

        return Inertia::render('AuditLogs/Index', [
            'logs' => $logs,
            'stats' => $stats,
            'filters' => $filters,
            'modules' => $this->activityLogService->getModuleOptions(),
            'actions' => $this->activityLogService->getActionOptions(),
        ]);
    }
}
