@extends('layouts.admin')

@section('title', $film->title)

@section('content')
    <div class="container">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <h2>{{ $film->title }}</h2>
            <a href="{{ route('films.index') }}" class="btn btn-secondary">← Torna alla lista</a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-img-container position-relative">
                        @if ($film->cover)
                            <img src="{{ asset('storage/' . $film->cover) }}" alt="{{ $film->title }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 w-100 text-muted p-4">
                                Nessuna immagine disponibile
                            </div>
                        @endif

                        <div class="card-description-overlay">
                            {{ $film->description }}
                        </div>

                        <div class="card-badges">
                            @foreach ($film->genres as $g)
                                <span class="badge bg-info text-dark">{{ $g->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h4 class="mb-3">Informazioni del film</h4>

                    <p><strong>Titolo:</strong> {{ $film->title }}</p>

                    @if ($film->year)
                        <p><strong>Anno di uscita:</strong> {{ $film->year }}</p>
                    @endif

                    <p><strong>Descrizione:</strong><br>
                        {{ $film->description ?: 'Nessuna descrizione disponibile.' }}
                    </p>

                    <p><strong>Generi:</strong></p>
                    <p>
                        @foreach ($film->genres as $g)
                            <span class="badge bg-info text-dark">{{ $g->name }}</span>
                        @endforeach
                    </p>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('films.edit', $film) }}" class="btn btn-warning">Modifica</a>

                        <form action="{{ route('films.destroy', $film) }}" method="POST"
                            onsubmit="return confirm('Eliminare definitivamente questo film?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Elimina</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .card-img-container {
            position: relative;
            overflow: hidden;
            max-height: 450px;
        }

        .card-img-container img {
            width: 100%;
            object-fit: cover;
        }

        .card-description-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            text-align: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card-img-container:hover .card-description-overlay {
            opacity: 1;
        }

        .card-badges {
            position: absolute;
            bottom: 10px;
            left: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
    </style>
@endsection
