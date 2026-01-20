<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Calculator;
use App\Models\Trip;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $devices = Device::with('calculator')->get();
        $calculators = Calculator::all();

        $deviceId = $request->get('device_id');
        $calculatorId = $request->get('calculator_id');
        $filter = $request->get('filter', 'today');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $selectedDevice = $deviceId ? Device::find($deviceId) : $devices->first();
        $selectedCalculator = $calculatorId ? Calculator::find($calculatorId) : Calculator::getDefault();

        $trips = collect();
        $stats = [
            'trips_count' => 0,
            'total_distance' => 0,
            'total_duration' => 0,
            'avg_speed' => 0,
        ];

        if ($selectedDevice) {
            $query = Trip::where('device_id', $selectedDevice->id);

            $dateRange = $this->getDateRange($filter, $startDate, $endDate);
            $query->whereBetween('begin', [$dateRange['start'], $dateRange['end']]);

            $trips = $query->orderBy('begin', 'desc')->get();

            $stats = [
                'trips_count' => $trips->count(),
                'total_distance' => $trips->sum('distance'),
                'total_duration' => $trips->sum('duration'),
                'avg_speed' => $trips->avg('avg_speed') ?? 0,
            ];
        }

        return view('dashboard', compact(
            'devices',
            'calculators',
            'selectedDevice',
            'selectedCalculator',
            'trips',
            'stats',
            'filter'
        ));
    }

    private function getDateRange($filter, $startDate = null, $endDate = null)
    {
        $now = Carbon::now();

        switch ($filter) {
            case 'today':
                return [
                    'start' => $now->copy()->startOfDay(),
                    'end' => $now->copy()->endOfDay(),
                ];
            case 'week':
                return [
                    'start' => $now->copy()->startOfWeek(),
                    'end' => $now->copy()->endOfWeek(),
                ];
            case 'month':
                return [
                    'start' => $now->copy()->startOfMonth(),
                    'end' => $now->copy()->endOfMonth(),
                ];
            case 'custom':
                return [
                    'start' => $startDate ? Carbon::parse($startDate)->startOfDay() : $now->copy()->subDays(7),
                    'end' => $endDate ? Carbon::parse($endDate)->endOfDay() : $now->copy()->endOfDay(),
                ];
            default:
                return [
                    'start' => $now->copy()->startOfDay(),
                    'end' => $now->copy()->endOfDay(),
                ];
        }
    }
}
