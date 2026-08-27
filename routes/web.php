<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Http\Controllers\LandingController::class)->name('home');

Route::middleware(['auth', 'active', 'verified'])->group(function () {
    Route::get('dashboard', \App\Http\Controllers\DashboardController::class)->name('dashboard');

    Route::resource('users', \App\Http\Controllers\UserController::class)
        ->except(['create', 'edit'])
        ->middleware('can:viewAny,' . \App\Models\User::class);

    Route::resource('ponds', \App\Http\Controllers\PondController::class)
        ->except(['create', 'edit'])
        ->middleware('can:viewAny,' . \App\Models\Pond::class);

    Route::resource('batches', \App\Http\Controllers\BatchController::class)
        ->except(['create', 'edit', 'show'])
        ->middleware('can:viewAny,' . \App\Models\Batch::class);

    Route::resource('feedings', \App\Http\Controllers\FeedingController::class)
        ->except(['create', 'edit', 'show'])
        ->middleware('can:viewAny,' . \App\Models\Feeding::class);

    Route::resource('harvests', \App\Http\Controllers\HarvestController::class)
        ->except(['create', 'edit', 'show'])
        ->middleware('can:viewAny,' . \App\Models\Harvest::class);

    Route::get('analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

    Route::get('audit-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('audit-logs.index');
    Route::get('map-configurations', [\App\Http\Controllers\MapConfigurationController::class, 'index'])->name('map-configurations.index');
    Route::patch('map-configurations', [\App\Http\Controllers\MapConfigurationController::class, 'update'])->name('map-configurations.update');
});

require __DIR__.'/settings.php';
