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

                        <div class="card-img-container position-relative">

                            <a href="{{ route('films.show', $film) }}" class="stretched-link"></a>

                            @if ($film->cover)
                                <img src="{{ asset('storage/' . $film->cover) }}" alt="{{ $film->title }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 w-100 text-muted">
                                    Nessuna immagine
                                </div>
                            @endif

                            <div class="card-overlay">{{ $film->title }}</div>

                            <div class="card-description-overlay">
                                {{ $film->description }}
                            </div>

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


@section('styles')
    <style>
        .card-img-container {
            position: relative;
            overflow: hidden;
        }

        .card-img-container img {
            width: 100%;
            height: 300px;
            object-fit: cover;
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

        .card-badges {
            position: absolute;
            bottom: 10px;
            left: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .card-img-container>.stretched-link::after {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            content: "";
        }
    </style>
@endsection
