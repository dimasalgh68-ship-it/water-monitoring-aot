<?php

use App\Http\Controllers\MonitoringController2;
use Illuminate\Support\Facades\Route;

Route::get('/', [MonitoringController2::class, 'index']);

// API endpoints untuk monitoring
Route::prefix('monitoring')->group(function () {
    Route::get('/data', [MonitoringController2::class, 'getData']);
    Route::get('/logs', [MonitoringController2::class, 'getLogs']);
    Route::get('/stats', [MonitoringController2::class, 'getStats']);
    Route::get('/export', [MonitoringController2::class, 'exportData']);
    Route::get('/alerts', [MonitoringController2::class, 'getAlerts']);
    Route::post('/alerts/{id}/resolve', [MonitoringController2::class, 'resolveAlert']);
});

// API endpoint untuk ESP32 (optional - jika ingin simpan ke database juga)
Route::post('/api/sensor/store', [MonitoringController2::class, 'storeSensorData']);

