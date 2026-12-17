<?php

use Illuminate\Support\Facades\Route;

// user controllers
use App\Http\Controllers\User\RegisterUser;

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

Route::post('/login',[ AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::group(['prefix' => 'v1/user'], function () {
    Route::post('/register', [RegisterUser::class, 'registerUser']);
});
