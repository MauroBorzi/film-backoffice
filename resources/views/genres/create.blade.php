@extends('layouts.admin')

@section('title', 'Aggiungi Genere')

@section('content')
    <div class="container">
        <h2 class="mb-4">Aggiungi Nuovo Genere</h2>

        <form action="{{ route('genres.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome Genere</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <button class="btn btn-success">Salva</button>
            <a href="{{ route('genres.index') }}" class="btn btn-secondary">Annulla</a>
        </form>
    </div>
@endsection
