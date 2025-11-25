<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\GenreController;

Route::get('/genres', [GenreController::class, 'index']);

Route::get('/films', [FilmController::class, 'index']);

Route::get('/films/{film}', [FilmController::class, 'show']);
