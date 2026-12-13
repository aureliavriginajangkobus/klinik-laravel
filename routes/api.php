<?php

use App\Http\Controllers\Api\ObatController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('obat', ObatController::class);
});