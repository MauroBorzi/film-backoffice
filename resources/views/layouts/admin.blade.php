<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backoffice - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            padding-top: 56px;
        }

        .sidebar {
            width: 220px;
            position: fixed;
            top: 56px;
            left: 0;
            bottom: 0;
            padding: 1rem;
            background-color: #f8f9fa;
            overflow-y: auto;
        }

        .content {
            margin-left: 220px;
            padding: 1rem;
        }

        .cover-preview,
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .card-img-container {
            position: relative;
            width: 100%;
            max-height: 300px;
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: #f8f9fa;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card-img-container img {
            width: auto;
            height: 100%;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .card-img-container:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 8px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            text-align: center;
            font-weight: bold;
        }

        .card-badges {
            position: absolute;
            top: 8px;
            left: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .card-badges .badge {
            font-size: 0.7rem;
        }

        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .content {
            margin-left: 220px;
            padding: 1rem;
            flex: 1;
        }

        footer {
            margin-left: 220px;
        }

        footer a {
            transition: color 0.3s, transform 0.3s;
        }

        footer a:hover {
            color: #0d6efd;
            transform: scale(1.05);
            text-decoration: none;
        }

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
        }

        .card-img-container:hover .card-description-overlay {
            opacity: 1;
        }

        .card-description-overlay {
            overflow-y: auto;
            max-height: 100%;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">🎬 Backoffice</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Accedi</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Registrati</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link @if (request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">📊
                    Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if (request()->routeIs('films.*')) active @endif"
                    href="{{ route('films.index') }}">🎞️ Film</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if (request()->routeIs('genres.*')) active @endif"
                    href="{{ route('genres.index') }}">🏷️ Generi</a>
            </li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white mt-4">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="mb-2 mb-md-0">
                &copy; {{ date('Y') }} Backoffice 🎬 | Tutti i diritti riservati
            </div>
            <div class="d-flex gap-3">
                <a href="#" class="text-white text-decoration-none">
                    <i class="bi bi-info-circle-fill"></i> Documentazione
                </a>
                <a href="#" class="text-white text-decoration-none">
                    <i class="bi bi-envelope-fill"></i> Contatti
                </a>
                <a href="#" class="text-white text-decoration-none">
                    <i class="bi bi-shield-lock-fill"></i> Privacy
                </a>
            </div>
        </div>
    </footer>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>

</html>
