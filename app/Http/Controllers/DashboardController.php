<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;

class DashboardController extends Controller
{
    public function index()
    {
        $filmsCount = Film::count();
        $genresCount = Genre::count();
        $latestFilms = Film::with('genres')->latest()->limit(5)->get();

        return view('dashboard', compact('filmsCount', 'genresCount', 'latestFilms'));
    }
}
