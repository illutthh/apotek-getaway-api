<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GatewayController;
use Illuminate\Support\Facades\Route;

// 5. Rute Terbuka untuk Login
Route::post('/login', [AuthController::class, 'login']);

// Grup Rute Terproteksi Token JWT (Harus Login)
Route::middleware(['auth:api'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // 7. Sektor Area API Gateway
    Route::prefix('gateway')->group(function () {

        // Meneruskan request profile
        Route::get('/profile', [GatewayController::class, 'profile']);

        // 8. Akses Layanan Pihak Ketiga (Bisa diakses oleh semua role)
        Route::get('/weather-monitor', [GatewayController::class, 'getExternalWeather']);

        // 6. Hak Akses Berbeda: Admin & User bisa GET Obat, tapi hanya Admin yang bisa POST Obat
        Route::get('/medicines', [GatewayController::class, 'handleMedicines'])->middleware('role:admin,user');
        Route::post('/medicines', [GatewayController::class, 'handleMedicines'])->middleware('role:admin');
    });
});