<?php

namespace App\Http\Controllers;

use App\Enums\UserRoleEnum;
use App\Models\User;
use App\Services\AnalyticsService;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function __construct(private readonly AnalyticsService $analyticsService) {}

    public function index(): Response
    {
        abort_unless(
            in_array(auth()->user()?->role?->name, [
                UserRoleEnum::OWNER->value,
                UserRoleEnum::SUPERVISOR->value,
            ]),
            403,
        );

        return Inertia::render('Analytics/Index', [
            'overview' => $this->analyticsService->overview(),
            'batches' => $this->analyticsService->perBatch(),
            'monthlyHarvest' => $this->analyticsService->monthlyHarvest(6),
        ]);
    }
}
