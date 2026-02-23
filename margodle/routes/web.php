<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BossController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/bossy', [BossController::class, 'index']);
use App\Http\Controllers\GameController;

Route::get('/game', [GameController::class, 'index']);
Route::post('/game', [GameController::class, 'guess']);
Route::get('/game/restart', [GameController::class, 'restart']);
Route::get('/game/search', [GameController::class, 'searchBosses']);
