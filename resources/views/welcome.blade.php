@extends('layouts.admin')

@section('title', 'Benvenuto')

@section('content')
    <div class="container py-4">

        <div class="row mb-4">
            <div class="col">
                <h1 class="fw-bold">Benvenuto nel Backoffice</h1>
                <p class="text-muted">Gestisci film, generi e contenuti tramite il pannello amministrativo.</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">Cosa puoi fare?</h4>
                        <p class="card-text">
                            Utilizza il menu laterale per accedere alla gestione dei contenuti.
                            Puoi creare, modificare e cancellare elementi proprio come nella dashboard.
                        </p>

                        <ul class="list-group list-group-flush mt-3">
                            <li class="list-group-item">🎬 Gestione Film</li>
                            <li class="list-group-item">🏷️ Gestione Generi</li>
                            <li class="list-group-item">📊 Statistiche veloci</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <img src="https://cdn-icons-png.flaticon.com/512/2798/2798007.png" alt="Cinema Icon"
                    class="img-fluid opacity-75">
            </div>
        </div>
    </div>
@endsection
