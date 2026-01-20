@extends('layouts.app')

@section('title', 'Dashboard - GPS Tracking')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Device</label>
                <select name="device_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Device</option>
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}" {{ $selectedDevice && $selectedDevice->id == $device->id ? 'selected' : '' }}>
                            {{ $device->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Calculator</label>
                <select name="calculator_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Calculator</option>
                    @foreach($calculators as $calculator)
                        <option value="{{ $calculator->id }}" {{ $selectedCalculator && $selectedCalculator->id == $calculator->id ? 'selected' : '' }}>
                            {{ $calculator->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter</label>
                <select name="filter" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="today" {{ $filter == 'today' ? 'selected' : '' }}>Today</option>
                    <option value="week" {{ $filter == 'week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ $filter == 'month' ? 'selected' : '' }}>This Month</option>
                    <option value="custom" {{ $filter == 'custom' ? 'selected' : '' }}>Custom Range</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Trips Today</div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['trips_count'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Total Distance</div>
            <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_distance'], 2) }} km</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Total Duration</div>
            <div class="text-3xl font-bold text-gray-900">{{ gmdate('H:i:s', $stats['total_duration']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-sm text-gray-500">Avg Speed</div>
            <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['avg_speed'], 2) }} km/h</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Route Map</h2>
        <div id="map" style="height: 400px;" class="rounded-lg"></div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Recent Trips</h2>
            <a href="{{ route('trips.export.pdf', request()->query()) }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Export PDF
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">End Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Distance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avg Speed</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($trips as $trip)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $trip->begin ? $trip->begin->format('Y-m-d H:i:s') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $trip->end ? $trip->end->format('Y-m-d H:i:s') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($trip->distance, 2) }} km
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ gmdate('H:i:s', $trip->duration) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($trip->avg_speed, 2) }} km/h
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                No trips found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const map = L.map('map').setView([0, 0], 2);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const trips = @json($trips);

    if (trips.length > 0) {
        const allCoordinates = [];

        trips.forEach(trip => {
            if (trip.route_coordinates && trip.route_coordinates.length > 0) {
                const coordinates = trip.route_coordinates.map(point => [point.lat || point.latitude, point.lon || point.longitude]);
                allCoordinates.push(...coordinates);

                const polyline = L.polyline(coordinates, {color: 'blue'}).addTo(map);
                L.marker(coordinates[0]).addTo(map)
                    .bindPopup(`Start: ${trip.begin}`);
                L.marker(coordinates[coordinates.length - 1]).addTo(map)
                    .bindPopup(`End: ${trip.end}`);
            }
        });

        if (allCoordinates.length > 0) {
            map.fitBounds(allCoordinates);
        }
    }
</script>
@endpush
@endsection
