<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'store'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::get('/me', [ApiAuthController::class, 'show']);
    Route::post('/logout', [ApiAuthController::class, 'destroy']);
    Route::apiResource('productos', ProductoController::class)->parameters(['productos' => 'producto'])->names('api.productos');
});
