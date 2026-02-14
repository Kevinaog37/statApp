<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AprendizController;
use App\Http\Controllers\ConductorController;

use App\Models\Aprendiz;
use Illuminate\Support\Facades\Route;

Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('usuario', UsuarioController::class);
    
    //Rutas de aprendiz
    Route::apiResource('aprendiz', AprendizController::class);

    //Rutas de conductor
    Route::apiResource('conductor', ConductorController::class);
});
