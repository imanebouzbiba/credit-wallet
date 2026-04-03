<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\AdminWalletController;

// Routes publiques
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// Routes protégées par JWT
Route::middleware('auth:api')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::get('/me',      [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    Route::prefix('wallet')->group(function () {
        Route::get('/',       [WalletController::class, 'index']);
        Route::post('/spend', [WalletController::class, 'spend']);
    });

    Route::middleware('checkrole:admin')->prefix('admin/wallet')->group(function () {
        Route::post('/{user}/credit', [AdminWalletController::class, 'credit']);
        Route::post('/{user}/debit',  [AdminWalletController::class, 'debit']);
    });

});