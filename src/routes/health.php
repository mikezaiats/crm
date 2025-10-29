<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Health\HealthController;

// Health
Route::prefix('health')->controller(HealthController::class)->group(function (): void {
    Route::get('live', 'live');
    Route::get('ready', 'ready');
    Route::get('status', 'status');
    Route::get('/metrics', [HealthController::class, 'metrics']);
});
