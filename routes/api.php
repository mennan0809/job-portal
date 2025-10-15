<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::apiResource('users', UserController::class);
Route::post('users/{id}/ban', [UserController::class, 'ban']);
Route::post('users/{id}/unban', [UserController::class, 'unban']);
