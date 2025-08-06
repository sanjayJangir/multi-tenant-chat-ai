<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CallTemplateController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
  // Public routes
  Route::post('register', [AuthController::class, 'register'])->name('register');
  Route::post('login',    [AuthController::class, 'login'])->name('login');

  // Protected routes
  Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::apiResource('templates', CallTemplateController::class);
  });
});
