<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json(['status' => 'API esta rodando']);
});

Route::get('/welcome', [MainController::class, 'welcome']);
Route::get('/time', [MainController::class, 'currentTime']);
Route::get('/date', [MainController::class, 'currentDate']);

Route::get('/greet/{name}', [MainController::class, 'greetClient']);
Route::post('/sum', [MainController::class, 'sum']);