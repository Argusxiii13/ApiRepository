<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GeoController;
use App\Http\Middleware\AuthenticateWithApiToken;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware([AuthenticateWithApiToken::class])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/geo', [GeoController::class, 'show']);
    Route::get('/history', [GeoController::class, 'history']);
    Route::delete('/history', [GeoController::class, 'deleteHistory']);
});
