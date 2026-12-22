<?php

use App\Http\Controllers\Admin\PreguntaController;
use App\Http\Controllers\Admin\SesionController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::post('/login', [SesionController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/preguntas', [PreguntaController::class, 'index']);
        Route::post('/preguntas', [PreguntaController::class, 'store']);
        Route::put('/preguntas/{pregunta}', [PreguntaController::class, 'update']);
    });
});
