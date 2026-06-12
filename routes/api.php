<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('v1/auth/register', [AuthController::class, 'register']);
Route::post('v1/auth/login', [AuthController::class, 'login']);

Route::post('v1/categories', [MenuController::class, 'categories']);
Route::get('v1/menu', [MenuController::class, 'index']);

Route::get('v1/zones', [OrderController::class, 'zones']);

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // Protected routes go here
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::post('orders/initialize', [OrderController::class, 'initializeOrder']);
});