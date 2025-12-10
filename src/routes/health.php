<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Health\HealthController;

// Health
Route::prefix('health')->group(function (): void {
    Route::get('/live', [HealthController::class, 'live']);
    Route::get('/ready', [HealthController::class, 'ready']);
    Route::get('/status', [HealthController::class, 'status']);
    Route::get('/geo-location', [HealthController::class, 'geoLocation']);
});
