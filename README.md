# Laravel GPS Tracking Application

A comprehensive GPS tracking application built with Laravel and Blade templates, integrated with Flespi API for real-time vehicle tracking and trip management.

## Features

- **Dashboard**: Real-time statistics, trip visualization, and interactive maps
- **Trip Management**: View, filter, and export trip data
- **Device Management**: Manage GPS tracking devices
- **Calculator Management**: Configure Flespi calculators
- **Settings**: Configure Flespi API integration
- **Map Visualization**: Interactive route maps using Leaflet.js
- **PDF Export**: Export trip data to PDF format
- **API Sync**: Automated synchronization with Flespi API

## Technology Stack

- **Framework**: Laravel 12
- **Database**: SQLite
- **Frontend**: Blade Templates + Tailwind CSS
- **Maps**: Leaflet.js
- **PDF Generation**: DomPDF
- **API Integration**: Flespi GPS Platform

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- SQLite3

### Installation Steps

1. **Install dependencies**
```bash
composer install
```

2. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure database** - Update `.env`:
```env
DB_CONNECTION=sqlite
```

4. **Create SQLite database**
```bash
touch database/database.sqlite
```

5. **Run migrations**
```bash
php artisan migrate
```

6. **Start development server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Quick Start

1. Navigate to **Settings** (`/settings`)
2. Enter Flespi API Token
3. Click "Sync from Flespi" for Calculators and Devices
4. Set a default calculator
5. Run sync command: `php artisan flespi:sync-trips`
6. View trips on Dashboard

## Project Structure

### Database Schema

- **Settings**: Key-value configuration storage
- **Calculators**: Flespi trip calculators
- **Devices**: GPS tracking devices
- **Trips**: Trip data with routes and statistics

### Service Layer

- **FlespiService**: API integration (getDevices, getCalculators, getTrips)
- **SettingsService**: Configuration management and data synchronization

### Controllers

- **DashboardController**: Main dashboard with statistics
- **SettingsController**: API configuration
- **CalculatorController**: Calculator CRUD
- **DeviceController**: Device CRUD
- **TripController**: Trip management and export

### Routes

- `/` - Dashboard
- `/settings` - Settings management
- `/calculators` - Calculators list
- `/devices` - Devices list
- `/trips` - Trips list and details
- `/trips/export/pdf` - PDF export

## Artisan Commands

### Sync Trips
```bash
# Sync all devices
php artisan flespi:sync-trips

# Sync specific device
php artisan flespi:sync-trips --device=1

# Sync last 7 days
php artisan flespi:sync-trips --days=7
```

## License

MIT License
