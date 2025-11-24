@extends('layouts.admin')

@section('title', 'Generi')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Generi</h2>
            <a href="{{ route('genres.create') }}" class="btn btn-success">Aggiungi Genere</a>
        </div>

        <table class="table table-striped table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 50%;">Nome</th>
                    <th style="width: 40%;">Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($genres as $genre)
                    <tr>
                        <td>{{ $genre->id }}</td>
                        <td><span class="badge bg-info text-dark">{{ $genre->name }}</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('genres.edit', $genre) }}" class="btn btn-warning btn-sm">✏️ Modifica</a>

                                <form action="{{ route('genres.destroy', $genre) }}" method="POST"
                                    onsubmit="return confirm('Eliminare questo genere?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">🗑️ Elimina</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
