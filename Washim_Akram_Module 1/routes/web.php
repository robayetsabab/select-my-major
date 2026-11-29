<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MajorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/majors', [MajorController::class, 'index']);

Route::get('/majors/{slug}/learning-path', [MajorController::class, 'show'])
    ->name('majors.learning-path');

Route::get('/majors/{slug}', [MajorController::class, 'show']);
