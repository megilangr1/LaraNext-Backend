<?php

use App\Http\Controllers\DummyController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => abort(404));

// Route::get('x', [DummyController::class, 'index']);
