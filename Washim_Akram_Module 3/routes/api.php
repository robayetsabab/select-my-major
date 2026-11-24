<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;

Route::prefix('v1')->group(function () {

    // Public Authentication Routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Authentication Routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);

    });

    // Admin Only Routes
    Route::middleware(['auth:sanctum', 'admin'])
        ->prefix('admin')
        ->group(function () {

            Route::get('/dashboard', function (Request $request) {
                return response()->json([
                    'message' => 'Welcome to Admin Dashboard',
                    'admin' => $request->user()->name,
                    'role' => $request->user()->role,
                ]);
            });

        });

});
