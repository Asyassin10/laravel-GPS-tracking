<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GPS Tracking')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('styles')
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex space-x-7">
                    <div>
                        <a href="{{ route('dashboard') }}" class="flex items-center">
                            <span class="font-semibold text-gray-700 text-lg">GPS Tracking</span>
                        </a>
                    </div>
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('dashboard') }}" class="py-2 px-3 text-gray-700 hover:text-blue-600 {{ request()->routeIs('dashboard') ? 'border-b-2 border-blue-600' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('trips.index') }}" class="py-2 px-3 text-gray-700 hover:text-blue-600 {{ request()->routeIs('trips.*') ? 'border-b-2 border-blue-600' : '' }}">
                            Trips
                        </a>
                        <a href="{{ route('devices.index') }}" class="py-2 px-3 text-gray-700 hover:text-blue-600 {{ request()->routeIs('devices.*') ? 'border-b-2 border-blue-600' : '' }}">
                            Devices
                        </a>
                        <a href="{{ route('calculators.index') }}" class="py-2 px-3 text-gray-700 hover:text-blue-600 {{ request()->routeIs('calculators.*') ? 'border-b-2 border-blue-600' : '' }}">
                            Calculators
                        </a>
                        <a href="{{ route('settings.index') }}" class="py-2 px-3 text-gray-700 hover:text-blue-600 {{ request()->routeIs('settings.*') ? 'border-b-2 border-blue-600' : '' }}">
                            Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
