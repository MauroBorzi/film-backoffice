@extends('layouts.admin')

@section('title', 'Modifica Genere')

@section('content')
    <div class="container">
        <h2 class="mb-4">Modifica Genere</h2>

        <form action="{{ route('genres.update', $genre) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nome Genere</label>
                <input type="text" name="name" class="form-control" value="{{ $genre->name }}" required>
            </div>

            <button class="btn btn-success">Aggiorna</button>
            <a href="{{ route('genres.index') }}" class="btn btn-secondary">Annulla</a>
        </form>
    </div>
@endsection
