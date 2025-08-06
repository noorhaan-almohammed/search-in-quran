<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TafsirController;

// Auth::routes();

Route::post('/login',[AuthController::class,'login']);
Route::post('/register',[AuthController::class,'register']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/me', function () {
        return response()->json([
            'user' => Auth::user()
        ]);
    });
});
Route::get('/tafsir/{sura}/{aya}', [TafsirController::class, 'show']);
Route::post('/semantic-search', [TafsirController::class, 'search']);
