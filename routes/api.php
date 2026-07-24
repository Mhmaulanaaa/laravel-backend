<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Master\PoliController;
use App\Http\Controllers\Api\Master\ObatController;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    // Public
    Route::post('/login', [AuthController::class, 'login']);
    // Refresh token (tidak memakai auth:api)
    Route::post('/refresh', [AuthController::class, 'refresh']);
});


/*
|--------------------------------------------------------------------------
| Protected Route
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    Route::prefix('auth')->group(function () {

        Route::get('/me', [AuthController::class, 'me']);

        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Master Route Protected JWT Services
    Route::prefix('master')->group(function () {

        // POLI
        Route::get('/poli', [PoliController::class, 'index']);
        Route::get('/poli/count', [PoliController::class, 'count']);
        Route::get('/poli/search', [PoliController::class, 'search']);
        Route::get('/poli/{poli_id}', [PoliController::class, 'show']);
        Route::post('/poli/create', [PoliController::class, 'store']);
        Route::put('/poli/update/{poli_id}', [PoliController::class, 'update']);
        Route::delete('/poli/delete/{poli_id}', [PoliController::class, 'destroy']);

        // OBAT
        Route::get('/obat', [ObatController::class, 'index']);
        Route::get('/obat/count', [ObatController::class, 'count']);
        Route::get('/obat/search', [ObatController::class, 'search']);
        Route::get('/obat/optionsobat', [ObatController::class, 'optionsobat']);
        Route::get('/obat/{obat_id}', [ObatController::class, 'show']);
        Route::post('/obat/create', [ObatController::class, 'store']);
        Route::put('/obat/update/{obat_id}', [ObatController::class, 'update']);
        Route::delete('/obat/delete/{obat_id}', [ObatController::class, 'destroy']);
    });
});
