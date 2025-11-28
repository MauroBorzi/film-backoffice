<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::with('genres')->get();
        return view('films.index', compact('films'));
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('films.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'year' => 'nullable|digits:4|integer',
            'cover' => 'nullable|image|max:2048',
            'genres' => 'array|required',
        ]);

        $data = $request->only('title', 'description', 'year');

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $data['cover'] = $path;
        }

        $film = Film::create($data);
        $film->genres()->attach($request->genres);

        return redirect()->route('films.index')->with('success', 'Film creato con successo!');
    }

    public function edit(Film $film)
    {
        $genres = Genre::all();
        return view('films.edit', compact('film', 'genres'));
    }

    public function update(Request $request, Film $film)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'year' => 'nullable|digits:4|integer',
            'cover' => 'nullable|image|max:2048',
            'genres' => 'array|required',
        ]);

        $data = $request->only('title', 'description', 'year');

        if ($request->hasFile('cover')) {
            // elimina cover precedente se esiste
            if ($film->cover && Storage::disk('public')->exists($film->cover)) {
                Storage::disk('public')->delete($film->cover);
            }
            $path = $request->file('cover')->store('covers', 'public');
            $data['cover'] = $path;
        }

        $film->update($data);
        $film->genres()->sync($request->genres);

        return redirect()->route('films.index')->with('success', 'Film aggiornato con successo!');
    }

    public function destroy(Film $film)
    {
        // elimina cover se esiste
        if ($film->cover && Storage::disk('public')->exists($film->cover)) {
            Storage::disk('public')->delete($film->cover);
        }

        // elimina il film dal database
        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Film eliminato con successo!');
    }
}
