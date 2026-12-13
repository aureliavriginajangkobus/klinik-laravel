<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ObatController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/obat');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {

    
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('obat', ObatController::class)->except(['show', 'destroy']);
    });

    
    Route::delete('/obat/{obat}', [ObatController::class, 'destroy'])
        ->name('obat.destroy')
        ->middleware('role:admin');
});
