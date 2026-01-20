<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Calculator;
use App\Models\Device;

class SettingsService
{
    public function getFlespiToken(): ?string
    {
        return Setting::get('flespi_token');
    }

    public function setFlespiToken(string $token): void
    {
        Setting::set('flespi_token', $token);
    }

    public function getDefaultCalculator(): ?Calculator
    {
        $defaultCalcId = Setting::get('default_calculator_id');

        if ($defaultCalcId) {
            return Calculator::find($defaultCalcId);
        }

        return Calculator::getDefault();
    }

    public function setDefaultCalculator(int $calculatorId): void
    {
        Calculator::where('is_default', true)->update(['is_default' => false]);

        $calculator = Calculator::find($calculatorId);
        if ($calculator) {
            $calculator->update(['is_default' => true]);
            Setting::set('default_calculator_id', $calculatorId);
        }
    }

    public function syncDevicesFromFlespi(FlespiService $flespiService): array
    {
        $response = $flespiService->getDevices();
        $synced = [];

        if (isset($response['result']) && is_array($response['result'])) {
            foreach ($response['result'] as $deviceData) {
                $device = Device::updateOrCreate(
                    ['device_id' => (string) $deviceData['id']],
                    [
                        'name' => $deviceData['name'] ?? 'Unnamed Device',
                        'ident' => $deviceData['ident'] ?? null,
                    ]
                );
                $synced[] = $device;
            }
        }

        return $synced;
    }

    public function syncCalculatorsFromFlespi(FlespiService $flespiService): array
    {
        $response = $flespiService->getCalculators();
        $synced = [];

        if (isset($response['result']) && is_array($response['result'])) {
            foreach ($response['result'] as $calcData) {
                $calculator = Calculator::updateOrCreate(
                    ['calculator_id' => (string) $calcData['id']],
                    [
                        'name' => $calcData['name'] ?? 'Unnamed Calculator',
                        'description' => $calcData['configuration']['type'] ?? null,
                    ]
                );
                $synced[] = $calculator;
            }
        }

        return $synced;
    }
}
