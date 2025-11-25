<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;

class FilmController extends Controller
{
    // Lista film con generi
    public function index()
    {
        $films = Film::with('genres')->orderBy('created_at', 'desc')->get();
        return response()->json($films);
    }

    // Dettaglio film singolo con generi
    public function show(Film $film)
    {
        $film->load('genres');
        return response()->json($film);
    }
}
