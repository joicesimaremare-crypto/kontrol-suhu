<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\AdaptiveController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\HistoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Smart Dehydrator IoT
|
*/

// ======================================================
// Dashboard
// ======================================================

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');


// ======================================================
// Manual Control
// ======================================================

// Halaman Manual Control
Route::get('/manual', [DeviceController::class, 'manual'])
    ->name('manual');

// Kontrol 1 Relay
Route::post('/device/{id}/status', [DeviceController::class, 'setStatus'])
    ->name('device.status');

// Semua Relay ON
Route::post('/device/all-on', [DeviceController::class, 'allOn'])
    ->name('device.allon');

// Semua Relay OFF
Route::post('/device/all-off', [DeviceController::class, 'allOff'])
    ->name('device.alloff');


// ======================================================
// Adaptive Control
// ======================================================

Route::get('/adaptive', [AdaptiveController::class, 'index'])
    ->name('adaptive');

Route::post('/adaptive/save', [AdaptiveController::class, 'save'])
    ->name('adaptive.save');


// ======================================================
// Setting
// ======================================================

Route::get('/setting', [SettingController::class, 'index'])
    ->name('setting');

Route::post('/setting/save', [SettingController::class, 'save'])
    ->name('setting.save');


// ======================================================
// History
// ======================================================

Route::get('/history', [HistoryController::class, 'index'])
    ->name('history');