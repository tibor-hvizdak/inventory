<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\PartController;

Route::get('/', [CarController::class, 'index']);

Route::resource('cars', CarController::class);
Route::resource('parts', PartController::class);