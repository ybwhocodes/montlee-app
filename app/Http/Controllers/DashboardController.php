<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Pond;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(private readonly AnalyticsService $analyticsService) {}

    public function __invoke(Request $request): Response
    {
        $overview = $this->analyticsService->overview();
        $dailyActivity = $this->analyticsService->dailyActivity(14); // 14 days
        $monthlyActivity = $this->analyticsService->monthlyActivity(6); // 6 months
        
        $stats = [
            'totalPonds' => Pond::count(),
            'activeBatches' => Batch::where('status', 'ACTIVE')->count(),
            'activeUsers' => User::where('status', true)->count(),
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'overview' => $overview,
            'dailyActivity' => $dailyActivity,
            'monthlyActivity' => $monthlyActivity,
        ]);
    }
}
