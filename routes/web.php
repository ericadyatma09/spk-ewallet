<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\PublicController;


Route::get('/', function () {
    return redirect()->route('public.home');
})->name('home');

Route::get('/beranda', [PublicController::class, 'home'])->name('public.home');
Route::get('/hasil', [PublicController::class, 'results'])->name('public.results');
Route::get('/penilaian/terima-kasih', [PublicController::class, 'thanks'])->name('ratings.thanks');
Route::get('/penilaian', [RatingController::class, 'create'])->name('ratings.create');
Route::post('/penilaian', [RatingController::class, 'store'])->middleware('throttle:10,1')->name('ratings.store');


/*
|--------------------------------------------------------------------------
| Guest
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});


/*
|--------------------------------------------------------------------------
| Semua User yang sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/impor', [ImportController::class, 'index'])->name('imports.index');
            Route::post('/impor/pratinjau', [ImportController::class, 'preview'])->name('imports.preview');
            Route::post('/impor/konfirmasi', [ImportController::class, 'confirm'])->name('imports.confirm');

            Route::get('/perhitungan', [
                CalculationController::class,
                'index'
            ])->name('calculations.index');

            Route::post('/perhitungan/proses', [
                CalculationController::class,
                'process'
            ])->name('calculations.process');

            Route::post('/perhitungan/bobot', [
                CalculationController::class,
                'calculateWeights'
            ])->name('calculations.weights');

            Route::post('/perhitungan/utilitas', [
                CalculationController::class,
                'calculateUtilities'
            ])->name('calculations.utilities');

            Route::post('/perhitungan/peringkat', [
                CalculationController::class,
                'calculateRanking'
            ])->name('calculations.ranking');

        });

});
