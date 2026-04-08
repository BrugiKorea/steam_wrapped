<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SteamController;
use App\Http\Controllers\GameController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/steam_test', [SteamController::class, 'testProfile']);
Route::get('/', [GameController::class, 'index'])->name('games.index');
Route::get('/game/{id}', [App\Http\Controllers\GameController::class, 'show'])->name('games.show');
