<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Device;
use App\Services\FlespiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $devices = Device::all();
        $query = Trip::with('device');

        if ($request->has('device_id') && $request->device_id) {
            $query->where('device_id', $request->device_id);
        }

        if ($request->has('start_date') && $request->start_date) {
            $query->where('begin', '>=', Carbon::parse($request->start_date)->startOfDay());
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('begin', '<=', Carbon::parse($request->end_date)->endOfDay());
        }

        $trips = $query->orderBy('begin', 'desc')->paginate(20);

        return view('trips.index', compact('trips', 'devices'));
    }

    public function show(Trip $trip)
    {
        $trip->load('device');
        return view('trips.show', compact('trip'));
    }

    public function sync(Request $request, FlespiService $flespiService)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'calculator_id' => 'required|exists:calculators,id',
        ]);

        try {
            $device = Device::find($request->device_id);
            $calculator = \App\Models\Calculator::find($request->calculator_id);

            $response = $flespiService->getTrips(
                $calculator->calculator_id,
                $device->device_id,
                [
                    'from' => now()->subDays(30)->timestamp,
                    'to' => now()->timestamp,
                ]
            );

            $synced = 0;
            if (isset($response['result']) && is_array($response['result'])) {
                foreach ($response['result'] as $tripData) {
                    Trip::updateOrCreate(
                        [
                            'device_id' => $device->id,
                            'trip_id' => $tripData['id'] ?? null,
                        ],
                        [
                            'begin' => isset($tripData['begin']) ? Carbon::createFromTimestamp($tripData['begin']) : null,
                            'end' => isset($tripData['end']) ? Carbon::createFromTimestamp($tripData['end']) : null,
                            'distance' => $tripData['distance'] ?? 0,
                            'duration' => $tripData['duration'] ?? 0,
                            'avg_speed' => $tripData['avg_speed'] ?? 0,
                            'max_speed' => $tripData['max_speed'] ?? 0,
                            'route_coordinates' => $tripData['points'] ?? [],
                            'flespi_data' => $tripData,
                        ]
                    );
                    $synced++;
                }
            }

            return redirect()->back()
                ->with('success', "{$synced} trips synced successfully");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to sync trips: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        $deviceId = $request->get('device_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Trip::with('device');

        if ($deviceId) {
            $query->where('device_id', $deviceId);
        }

        if ($startDate) {
            $query->where('begin', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate) {
            $query->where('begin', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $trips = $query->orderBy('begin', 'desc')->get();

        $pdf = Pdf::loadView('trips.pdf', compact('trips'));

        return $pdf->download('trips-export-' . now()->format('Y-m-d') . '.pdf');
    }
}
