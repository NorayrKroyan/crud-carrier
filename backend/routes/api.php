<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarrierController;

Route::get('/carriers', [CarrierController::class, 'index']);
Route::post('/carriers', [CarrierController::class, 'store']);
Route::put('/carriers/{id}', [CarrierController::class, 'update']);
Route::delete('/carriers/{id}', [CarrierController::class, 'destroy']);
Route::post('/carriers/{id}/restore', [CarrierController::class, 'restore']);
