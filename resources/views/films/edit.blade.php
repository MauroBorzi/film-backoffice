@extends('layouts.admin')

@section('title', 'Modifica Film')

@section('content')
    <div class="container">
        <h2 class="mb-4">Modifica Film</h2>

        <form action="{{ route('films.update', $film) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Titolo --}}
            <div class="mb-3">
                <label class="form-label">Titolo</label>
                <input type="text" name="title" class="form-control" value="{{ $film->title }}" required>
            </div>

            {{-- Descrizione --}}
            <div class="mb-3">
                <label class="form-label">Descrizione</label>
                <textarea name="description" class="form-control">{{ $film->description }}</textarea>
            </div>

            {{-- Anno e Cover --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Anno</label>
                    <input type="number" name="year" class="form-control" value="{{ $film->year }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Cover</label>
                    <input type="file" name="cover" id="coverInput" class="form-control" accept="image/*">

                    <div class="mt-2 position-relative border border-secondary rounded"
                        style="width: 100%; height: 200px; overflow: hidden;">
                        {{-- Placeholder --}}
                        <div id="coverPreviewPlaceholder"
                            class="d-flex align-items-center justify-content-center w-100 h-100 text-muted placeholder-hover"
                            @if ($film->cover) style="display:none;" @endif>
                            Anteprima cover
                        </div>

                        {{-- Anteprima immagine --}}
                        @if ($film->cover)
                            <img src="{{ asset('storage/' . $film->cover) }}" id="coverPreview" class="cover-preview"
                                style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain;">
                        @else
                            <img id="coverPreview" class="cover-preview"
                                style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain; display:none;">
                        @endif
                    </div>
                </div>
            </div>

            {{-- Generi --}}
            <div class="mb-3">
                <label class="form-label">Generi</label>
                <div>
                    @foreach ($genres as $g)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="genres[]" value="{{ $g->id }}"
                                @if ($film->genres->contains($g->id)) checked @endif>
                            <label class="form-check-label">{{ $g->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <button class="btn btn-success">Aggiorna</button>
            <a href="{{ route('films.index') }}" class="btn btn-secondary">Annulla</a>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        const input = document.getElementById('coverInput');
        const preview = document.getElementById('coverPreview');
        const placeholder = document.getElementById('coverPreviewPlaceholder');

        input?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) {
                preview.style.display = 'none';
                if (placeholder) placeholder.style.display = 'flex';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(ev) {
                preview.src = ev.target.result;
                preview.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
            }
            reader.readAsDataURL(file);
        });
    </script>
@endsection
