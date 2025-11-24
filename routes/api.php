<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FilmController;

// Lista tutti i film con i generi
Route::get('/films', [FilmController::class, 'index']);

// Dettaglio singolo film con i generi
Route::get('/films/{film}', [FilmController::class, 'show']);
