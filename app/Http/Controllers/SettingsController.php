<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calculator;
use App\Models\Device;
use App\Models\Setting;
use App\Services\FlespiService;
use App\Services\SettingsService;

class SettingsController extends Controller
{
    public function index()
    {
        $calculators = Calculator::all();
        $devices = Device::with('calculator')->get();
        $flespiToken = Setting::get('flespi_token');

        return view('settings.index', compact('calculators', 'devices', 'flespiToken'));
    }

    public function updateToken(Request $request)
    {
        $request->validate([
            'flespi_token' => 'required|string',
        ]);

        Setting::set('flespi_token', $request->flespi_token);

        return redirect()->route('settings.index')
            ->with('success', 'Flespi API token updated successfully');
    }

    public function syncDevices(FlespiService $flespiService, SettingsService $settingsService)
    {
        try {
            $devices = $settingsService->syncDevicesFromFlespi($flespiService);

            return redirect()->route('settings.index')
                ->with('success', count($devices) . ' devices synced successfully');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')
                ->with('error', 'Failed to sync devices: ' . $e->getMessage());
        }
    }

    public function syncCalculators(FlespiService $flespiService, SettingsService $settingsService)
    {
        try {
            $calculators = $settingsService->syncCalculatorsFromFlespi($flespiService);

            return redirect()->route('settings.index')
                ->with('success', count($calculators) . ' calculators synced successfully');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')
                ->with('error', 'Failed to sync calculators: ' . $e->getMessage());
        }
    }
}
