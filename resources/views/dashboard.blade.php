@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Film totali</h5>
                        <p class="card-text fs-3">{{ $filmsCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Generi</h5>
                        <p class="card-text fs-3">{{ $genresCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body d-flex flex-column align-items-center">
                        <h5 class="card-title">Azione rapida</h5>
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('films.create') }}" class="btn btn-primary btn-sm">Aggiungi Film</a>
                            <a href="{{ route('genres.create') }}" class="btn btn-success btn-sm">Aggiungi Genere</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h4>Ultimi film</h4>
        <div class="row g-4">
            @foreach ($latestFilms as $film)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-img-container position-relative">
                            @if ($film->cover)
                                <img src="{{ asset('storage/' . $film->cover) }}" alt="{{ $film->title }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 w-100 text-muted">
                                    Nessuna immagine
                                </div>
                            @endif

                            {{-- Overlay titolo --}}
                            <div class="card-overlay">{{ $film->title }}</div>

                            {{-- Overlay descrizione --}}
                            <div class="card-description-overlay">
                                {{ $film->description }}
                            </div>

                            {{-- Badge generi --}}
                            <div class="card-badges">
                                @foreach ($film->genres as $g)
                                    <span class="badge bg-info text-dark">{{ $g->name }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="card-body">
                            <p class="card-text text-muted">Anno: {{ $film->year }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .card-img-container {
            position: relative;
            overflow: hidden;
        }

        .card-description-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
            overflow-y: auto;
        }

        .card-img-container:hover .card-description-overlay {
            opacity: 1;
        }
    </style>
@endsection
