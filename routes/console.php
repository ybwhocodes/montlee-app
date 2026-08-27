<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('notifications:feeding-reminders')->everyFifteenMinutes();
Schedule::command('notifications:harvest-reminders')->dailyAt('08:00');
Schedule::command('notifications:pond-alerts')->dailyAt('09:00');
