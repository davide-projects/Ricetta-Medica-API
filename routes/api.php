<?php

use App\Http\Controllers\Api\RicettaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PazienteController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('pazienti', PazienteController::class);
    Route::apiResource('ricette', RicettaController::class);
});
