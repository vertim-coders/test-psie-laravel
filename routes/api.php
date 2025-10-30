<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);
});

Route::get('jobs', [JobController::class, 'index']);
Route::get('jobs/{job}', [JobController::class, 'show']);

Route::middleware(['auth:sanctum'])->group(function () {
    // Admin-only via policies
    Route::post('jobs', [JobController::class, 'store']);
    Route::put('jobs/{job}', [JobController::class, 'update']);
    Route::delete('jobs/{job}', [JobController::class, 'destroy']);

    // Candidate
    Route::post('jobs/{job}/apply', [ApplicationController::class, 'store']);
    Route::get('me/applications', [ApplicationController::class, 'mine']);

    // Admin
    Route::get('jobs/{job}/applications', [ApplicationController::class, 'index']);
    Route::patch('applications/{application}', [ApplicationController::class, 'updateStatus']);
});
