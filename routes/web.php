<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\TripController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Settings
Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::post('/token', [SettingsController::class, 'updateToken'])->name('token.update');
    Route::post('/sync-devices', [SettingsController::class, 'syncDevices'])->name('sync.devices');
    Route::post('/sync-calculators', [SettingsController::class, 'syncCalculators'])->name('sync.calculators');
});

// Calculators
Route::prefix('calculators')->name('calculators.')->group(function () {
    Route::get('/', [CalculatorController::class, 'index'])->name('index');
    Route::post('/', [CalculatorController::class, 'store'])->name('store');
    Route::put('/{calculator}', [CalculatorController::class, 'update'])->name('update');
    Route::delete('/{calculator}', [CalculatorController::class, 'destroy'])->name('destroy');
    Route::post('/{calculator}/set-default', [CalculatorController::class, 'setDefault'])->name('set-default');
});

// Devices
Route::prefix('devices')->name('devices.')->group(function () {
    Route::get('/', [DeviceController::class, 'index'])->name('index');
    Route::post('/', [DeviceController::class, 'store'])->name('store');
    Route::put('/{device}', [DeviceController::class, 'update'])->name('update');
    Route::delete('/{device}', [DeviceController::class, 'destroy'])->name('destroy');
});

// Trips
Route::prefix('trips')->name('trips.')->group(function () {
    Route::get('/', [TripController::class, 'index'])->name('index');
    Route::get('/{trip}', [TripController::class, 'show'])->name('show');
    Route::post('/sync', [TripController::class, 'sync'])->name('sync');
    Route::get('/export/pdf', [TripController::class, 'exportPdf'])->name('export.pdf');
});
