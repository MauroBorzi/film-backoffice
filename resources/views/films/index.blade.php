@extends('layouts.admin')

@section('title', 'Film')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Lista Film</h2>
            <a href="{{ route('films.create') }}" class="btn btn-primary">Aggiungi Film</a>
        </div>

        <div class="row g-4">
            @foreach ($films as $film)
                <div class="col-md-3">
                    <div class="card h-100">
                        <div class="card-img-container">
                            @if ($film->cover)
                                <img src="{{ asset('storage/' . $film->cover) }}" alt="{{ $film->title }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 w-100 text-muted">
                                    Nessuna immagine
                                </div>
                            @endif

                            {{-- Overlay titolo --}}
                            <div class="card-overlay">{{ $film->title }}</div>

                            {{-- Badge generi --}}
                            <div class="card-badges">
                                @foreach ($film->genres as $g)
                                    <span class="badge bg-info text-dark">{{ $g->name }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <p class="card-text text-muted">Anno: {{ $film->year }}</p>
                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('films.edit', $film) }}"
                                    class="btn btn-warning btn-sm flex-fill">Modifica</a>
                                <form action="{{ route('films.destroy', $film) }}" method="POST" class="flex-fill"
                                    onsubmit="return confirm('Eliminare questo film?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm w-100">Elimina</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
