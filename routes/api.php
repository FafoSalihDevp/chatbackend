<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// use PharIo\Manifest\Author;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// ----------- Login --------------

Route::post('/login', [AuthController::class, 'login']);

// ----------- Register --------------

Route::post('/register', [AuthController::class, 'register']);



Route::middleware('auth:sanctum')->group(function () {

    // ---------- Logout --------------
    Route::post('/logout', [AuthController::class, 'logout']);

    // ----------- EditProfile ----------
    Route::put('/user/profile', [AuthController::class, 'editProfile']);
});


