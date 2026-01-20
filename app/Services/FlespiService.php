<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Setting;

class FlespiService
{
    protected string $baseUrl = 'https://flespi.io';
    protected ?string $token = null;

    public function __construct()
    {
        try {
            $this->token = Setting::get('flespi_token');
        } catch (\Exception $e) {
            // Settings table might not exist yet during installation
            $this->token = null;
        }
    }

    public function setToken(string $token): void
    {
        $this->token = $token;
    }

    protected function makeRequest(string $method, string $endpoint, array $data = [])
    {
        if (!$this->token) {
            throw new \Exception('Flespi API token not configured');
        }

        $response = Http::withHeaders([
            'Authorization' => "FlespiToken {$this->token}",
            'Accept' => 'application/json',
        ])->{$method}("{$this->baseUrl}{$endpoint}", $data);

        if ($response->failed()) {
            throw new \Exception("Flespi API request failed: {$response->body()}");
        }

        return $response->json();
    }

    public function getDevices()
    {
        return $this->makeRequest('get', '/gw/devices');
    }

    public function getCalculators()
    {
        return $this->makeRequest('get', '/gw/calcs');
    }

    public function getTrips(string $calculatorId, string $deviceId, array $params = [])
    {
        $endpoint = "/gw/calcs/{$calculatorId}/devices/{$deviceId}/intervals/all";

        if (!empty($params)) {
            $endpoint .= '?' . http_build_query($params);
        }

        return $this->makeRequest('get', $endpoint);
    }

    public function testConnection(): bool
    {
        try {
            $this->getDevices();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
