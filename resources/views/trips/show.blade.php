@extends('layouts.app')

@section('title', 'Trip Details - GPS Tracking')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Trip Details</h1>
        <a href="{{ route('trips.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
            Back to Trips
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Trip Information</h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Device</dt>
                    <dd class="text-lg text-gray-900">{{ $trip->device->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Start Time</dt>
                    <dd class="text-lg text-gray-900">{{ $trip->begin ? $trip->begin->format('Y-m-d H:i:s') : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">End Time</dt>
                    <dd class="text-lg text-gray-900">{{ $trip->end ? $trip->end->format('Y-m-d H:i:s') : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Distance</dt>
                    <dd class="text-lg text-gray-900">{{ number_format($trip->distance, 2) }} km</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="text-lg text-gray-900">{{ gmdate('H:i:s', $trip->duration) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Average Speed</dt>
                    <dd class="text-lg text-gray-900">{{ number_format($trip->avg_speed, 2) }} km/h</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Max Speed</dt>
                    <dd class="text-lg text-gray-900">{{ number_format($trip->max_speed, 2) }} km/h</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Route Map</h2>
            <div id="map" style="height: 400px;" class="rounded-lg"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const map = L.map('map').setView([0, 0], 2);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const trip = @json($trip);

    if (trip.route_coordinates && trip.route_coordinates.length > 0) {
        const coordinates = trip.route_coordinates.map(point => [
            point.lat || point.latitude,
            point.lon || point.longitude
        ]);

        const polyline = L.polyline(coordinates, {color: 'blue'}).addTo(map);

        L.marker(coordinates[0]).addTo(map)
            .bindPopup('Start: ' + trip.begin);
        L.marker(coordinates[coordinates.length - 1]).addTo(map)
            .bindPopup('End: ' + trip.end);

        map.fitBounds(polyline.getBounds());
    }
</script>
@endpush
@endsection
