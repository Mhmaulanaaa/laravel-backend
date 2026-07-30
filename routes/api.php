<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Master\PoliController;
use App\Http\Controllers\Api\Master\ObatController;
use App\Http\Controllers\Api\Transaksi\InovasiController;
use App\Http\Controllers\Api\Transaksi\SoetomoNewsController;

// Public Controllers
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\InovasiPublicController;
use App\Http\Controllers\Public\SoetomoNewsPublicController;

Route::prefix('public')->group(function () {
    Route::get('/home', [LandingController::class, 'home']);

    Route::get('/landing/inovasi/{id}', [LandingController::class, 'detail']);

    // Inovasi
    Route::get('/inovasi', [InovasiPublicController::class, 'index']);

    Route::get('/inovasi/{id}', [InovasiPublicController::class, 'show']);

    Route::get('/inovasi-search', [InovasiPublicController::class, 'search']);

    // SoetomoNews
    Route::get('/soetomo-news', [SoetomoNewsPublicController::class, 'index']);

    Route::get('/soetomo-news/{id}', [SoetomoNewsPublicController::class, 'show']);

    Route::get('/soetomo-news-search', [SoetomoNewsPublicController::class, 'search']);
});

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

    // Master & Transaksi Route Protected JWT Services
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

    Route::prefix('transaksi')->group(function () {

        // INOVASI
        Route::get('/inovasi', [InovasiController::class, 'index']);
        Route::get('/inovasi/count', [InovasiController::class, 'count']);
        Route::get('/inovasi/search', [InovasiController::class, 'search']);
        Route::get('/inovasi/optionsinovasi', [InovasiController::class, 'optionsinovasi']);
        Route::get('/inovasi/{inovasi_id}', [InovasiController::class, 'show']);
        Route::post('/inovasi/create', [InovasiController::class, 'store']);
        Route::put('/inovasi/update/{inovasi_id}', [InovasiController::class, 'update']);
        Route::delete('/inovasi/delete/{inovasi_id}', [InovasiController::class, 'destroy']);

        // SOETOMO NEWS
        Route::get('/soetomo-news', [SoetomoNewsController::class, 'index']);
        Route::get('/soetomo-news/count', [SoetomoNewsController::class, 'count']);
        Route::get('/soetomo-news/search', [SoetomoNewsController::class, 'search']);
        Route::get('/soetomo-news/optionssoetomonews', [SoetomoNewsController::class, 'optionssoetomonews']);
        Route::get('/soetomo-news/{soetomo_news_id}', [SoetomoNewsController::class, 'show']);
        Route::post('/soetomo-news/create', [SoetomoNewsController::class, 'store']);
        Route::put('/soetomo-news/update/{soetomo_news_id}', [SoetomoNewsController::class, 'update']);
        Route::delete('/soetomo-news/delete/{soetomo_news_id}', [SoetomoNewsController::class, 'destroy']);
    });
});
