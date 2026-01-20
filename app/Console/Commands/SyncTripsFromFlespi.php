<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Device;
use App\Models\Calculator;
use App\Models\Trip;
use App\Services\FlespiService;
use Carbon\Carbon;

class SyncTripsFromFlespi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flespi:sync-trips
                            {--device= : Specific device ID to sync}
                            {--days=30 : Number of days to sync (default: 30)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync trips from Flespi API for all devices or a specific device';

    protected FlespiService $flespiService;

    public function __construct(FlespiService $flespiService)
    {
        parent::__construct();
        $this->flespiService = $flespiService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting trip synchronization from Flespi...');

        $deviceId = $this->option('device');
        $days = (int) $this->option('days');

        $devices = $deviceId
            ? Device::where('id', $deviceId)->get()
            : Device::all();

        if ($devices->isEmpty()) {
            $this->error('No devices found.');
            return 1;
        }

        $defaultCalculator = Calculator::getDefault();
        if (!$defaultCalculator) {
            $this->error('No default calculator set. Please set a default calculator first.');
            return 1;
        }

        $totalSynced = 0;

        foreach ($devices as $device) {
            $this->info("Syncing trips for device: {$device->name}");

            $calculator = $device->calculator ?? $defaultCalculator;

            try {
                $response = $this->flespiService->getTrips(
                    $calculator->calculator_id,
                    $device->device_id,
                    [
                        'from' => now()->subDays($days)->timestamp,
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

                $this->info("  Synced {$synced} trips for {$device->name}");
                $totalSynced += $synced;

            } catch (\Exception $e) {
                $this->error("  Failed to sync trips for {$device->name}: {$e->getMessage()}");
            }
        }

        $this->info("Total trips synced: {$totalSynced}");
        return 0;
    }
}
