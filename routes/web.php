<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StatisticController;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

// Halaman login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Halaman register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
// Proses register
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (harus login)
Route::get('/', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


Route::middleware('auth')->group(function () {

    Route::resource('teams', TeamController::class);
    Route::resource('players', PlayerController::class);
    Route::resource('matches', MatchController::class);

    Route::get('matches/{match}/score', [MatchController::class, 'score'])
        ->name('matches.score');

    Route::post('matches/{match}/score', [MatchController::class, 'storeScore'])
        ->name('matches.storeScore');

    Route::get('/standings', function () {
        $standings = \App\Models\Standing::with('team')
            ->orderByDesc('points')
            ->orderByDesc('goal_difference')
            ->get();
        return view('standings.index', compact('standings'));
    })->name('standings.index');

    Route::get('/statistics/top-scorer', [StatisticController::class, 'topScorer'])
        ->name('statistics.topscorer');
});

