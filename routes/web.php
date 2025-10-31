<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\SongsController;
use App\Http\Controllers\SoController;
use App\Http\Controllers\SchoolYearController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('posts', PostsController::class)
    ->middleware(['auth', 'verified']);

Route::resource('songs', SongsController::class)
    ->middleware(['auth', 'verified']);

Route::post('songs/{song}/add-genre', [SongsController::class, 'addGenre'])
    ->middleware(['auth', 'verified'])
    ->name('songs.add-genre');

Route::resource('sos', SoController::class)
    ->middleware(['auth', 'verified']);

Route::resource('schoolyears', SchoolYearController::class)
    ->middleware(['auth', 'verified']);
    

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
