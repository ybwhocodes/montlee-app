<?php

namespace App\Listeners;

use App\Services\ActivityLogService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;

class LogAuthenticationActivity
{
    public function __construct(
        protected ActivityLogService $activityLogService,
        protected Request $request,
    ) {}

    public function handle(Login|Logout $event): void
    {
        $userId = $event->user?->getAuthIdentifier();
        if (! $userId) {
            return;
        }

        $action = $event instanceof Login ? 'login' : 'logout';
        $method = $action === 'login' ? 'logLogin' : 'logLogout';

        $this->activityLogService->{$method}((int) $userId, $this->request);
    }
}
