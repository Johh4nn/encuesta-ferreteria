<?php

use App\Http\Controllers\Admin\SesionController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::post('/login', [SesionController::class, 'login']);
});
