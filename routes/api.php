<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BalitaApiController;
use App\Http\Controllers\Api\PemeriksaanApiController;
use App\Http\Controllers\Api\JadwalApiController;
use App\Http\Controllers\Api\ImunisasiApiController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('balita', BalitaApiController::class);
    Route::apiResource('pemeriksaan', PemeriksaanApiController::class);
    Route::apiResource('jadwal', JadwalApiController::class);
    Route::apiResource('imunisasi', ImunisasiApiController::class);
});