<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DummyController;
use App\Http\Controllers\StreamDocumentController;
use App\Http\Controllers\v1\MasterData\KecamatanController;
use App\Http\Controllers\v1\MasterData\KelurahanController;
use App\Http\Controllers\v1\MasterData\UserController;
use App\Http\Controllers\v1\Reference\RolesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('dummy', DummyController::class);

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::prefix('v1')->group(function () {

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::prefix('master-data')->group(function () {
            Route::apiResource('users', UserController::class);
            Route::apiResource('kecamatan', KecamatanController::class);
            Route::apiResource('kelurahan', KelurahanController::class);
        });

        Route::prefix('references')->group(function () {
            Route::get('/roles', [RolesController::class, 'list'])->middleware('role:MeGGi|Administrator');
            Route::get('/kecamatan', [KecamatanController::class, 'list']);
            Route::get('/kelurahan', [KelurahanController::class, 'list']);
        });
    });
});

// Public File
Route::get('/public-file/{folder}/{filename}', [StreamDocumentController::class, 'getPublicFile'])->name('public-file.view');
Route::post('/public-file/{folder}/{filename}', [StreamDocumentController::class, 'downloadPublicFile'])->name('public-file.download');

// Private File
Route::match(['get', 'post'], '/private-file/{folder}/{filename}', [StreamDocumentController::class, 'getPrivateFile'])->name('private-file')->middleware(['auth:sanctum', 'role:MeGGi|Administrator|Operator']);
