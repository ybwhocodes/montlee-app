<?php

namespace App\Http\Controllers;

use App\Enums\UserRoleEnum;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function index(Request $request): Response
    {
        abort_unless(
            in_array(auth()->user()?->role?->name, [
                UserRoleEnum::OWNER->value,
                UserRoleEnum::SUPERVISOR->value,
            ]),
            403,
        );

        $tab = $request->input('tab', 'feedings');

        $data = match ($tab) {
            'feedings' => [
                'rows' => $this->reportService->feedingReport($request->input('from'), $request->input('to')),
                'filters' => ['from' => $request->input('from'), 'to' => $request->input('to')],
            ],
            'harvests' => [
                'rows' => $this->reportService->harvestReport($request->input('from'), $request->input('to')),
                'filters' => ['from' => $request->input('from'), 'to' => $request->input('to')],
            ],
            default => [
                'rows' => $this->reportService->feedingReport($request->input('from'), $request->input('to')),
                'filters' => ['from' => $request->input('from'), 'to' => $request->input('to')],
            ],
        };

        return Inertia::render('Reports/Index', [
            'tab' => $tab,
            'rows' => $data['rows'],
            'filters' => $data['filters'],
        ]);
    }
}
