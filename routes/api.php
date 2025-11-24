<?php

use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\GenreController;

Route::get('/films', [FilmController::class, 'index']);
Route::get('/films/{film}', [FilmController::class, 'show']);
Route::get('/genres', [GenreController::class, 'index']);
