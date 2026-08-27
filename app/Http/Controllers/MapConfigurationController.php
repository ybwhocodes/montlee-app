<?php

namespace App\Http\Controllers;

use App\Models\MapConfiguration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MapConfigurationController extends Controller
{
    public function index(): Response
    {
        $configuration = MapConfiguration::query()->first();

        return Inertia::render('MapConfigurations/Index', [
            'configuration' => $configuration,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'center_latitude' => ['required', 'numeric', 'between:-90,90'],
            'center_longitude' => ['required', 'numeric', 'between:-180,180'],
            'default_zoom' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $configuration = MapConfiguration::query()->firstOrFail();
        $configuration->update($validated);

        return back()->with('success', 'Konfigurasi peta berhasil diperbarui.');
    }
}
