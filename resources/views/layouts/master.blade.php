<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Movies List')</title>

    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Include any additional stylesheets or scripts here -->
    <style>
        :root {
            --cinema-navy: #0f172a;
            --cinema-navy-light: #1e293b;
            --cinema-gold: #f59e0b;
            --cinema-gold-hover: #d97706;
            --cinema-surface: #f8fafc;
            --cinema-border: #e2e8f0;
            --cinema-text: #0f172a;
            --cinema-muted: #475569;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--cinema-surface);
            color: var(--cinema-text);
        }

        .site-header {
            background-color: var(--cinema-navy);
            border-bottom: 3px solid var(--cinema-gold);
        }

        .header-banner {
            background-color: var(--cinema-navy);
            padding-block: 1rem;
        }

        .header-brand-img {
            display: block;
            width: 100%;
            max-width: 320px;
            height: auto;
            margin-inline: auto;
            border-radius: 0.5rem;
        }

        .site-navbar {
            background-color: var(--cinema-navy-light);
        }

        .site-navbar .navbar-brand {
            font-weight: 700;
            color: var(--cinema-gold);
            letter-spacing: 0.02em;
        }

        .site-navbar .nav-link {
            color: #e2e8f0;
            font-weight: 500;
            padding: 0.5rem 0.85rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .site-navbar .nav-link:hover,
        .site-navbar .nav-link:focus-visible {
            color: #ffffff;
            background-color: rgba(245, 158, 11, 0.16);
        }

        .site-navbar .nav-link[aria-current="page"] {
            color: var(--cinema-navy);
            background-color: var(--cinema-gold);
            font-weight: 700;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        .films-table-wrapper:focus-visible {
            outline: 3px solid var(--cinema-gold);
            outline-offset: 2px;
        }

        .cinema-card {
            border: 1px solid var(--cinema-border);
            border-radius: 0.75rem;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }

        .cinema-card-header {
            background-color: var(--cinema-navy);
            color: #ffffff;
            border-bottom: 2px solid var(--cinema-gold);
            border-top-left-radius: calc(0.75rem - 1px);
            border-top-right-radius: calc(0.75rem - 1px);
        }

        .form-control {
            font-size: max(1rem, 1em);
            min-height: 48px;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            border-color: var(--cinema-navy);
            box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25);
        }

        .form-control:user-invalid {
            border-color: #dc3545;
        }

        .btn-cinema {
            background-color: var(--cinema-navy);
            border-color: var(--cinema-navy);
            color: #ffffff;
            font-weight: 600;
            min-height: 48px;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .btn-cinema:hover,
        .btn-cinema:focus-visible {
            background-color: var(--cinema-gold);
            border-color: var(--cinema-gold);
            color: var(--cinema-navy);
        }

        .catalog-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 48px;
            font-weight: 500;
            color: var(--cinema-text);
            transition: background-color 0.2s ease, padding-inline-start 0.2s ease;
        }

        .catalog-link:hover {
            background-color: #fef3c7;
            color: var(--cinema-navy);
            padding-inline-start: 1.5rem;
            text-decoration: none;
        }

        .films-table-wrapper {
            container-type: inline-size;
            max-block-size: 75vh;
            overflow: auto;
            border: 1px solid var(--cinema-border);
        }

        .films-table thead th {
            position: sticky;
            inset-block-start: 0;
            z-index: 2;
            background-color: var(--cinema-navy);
            color: #ffffff;
            border-bottom: 2px solid var(--cinema-gold);
            white-space: nowrap;
        }

        .films-table td,
        .films-table th {
            vertical-align: middle;
        }

        .film-poster {
            width: 100px;
            height: 120px;
            object-fit: cover;
            display: block;
        }

        @container (width < 600px) {
            .films-table,
            .films-table thead,
            .films-table tbody,
            .films-table tr,
            .films-table th,
            .films-table td {
                display: block;
                width: 100%;
            }

            .films-table thead {
                display: none;
            }

            .films-table tbody tr {
                margin-block-end: 1rem;
                border: 1px solid var(--cinema-border);
                border-radius: 0.5rem;
                overflow: hidden;
                background-color: #ffffff;
            }

            .films-table tbody th {
                background-color: var(--cinema-navy);
                color: #ffffff;
                padding: 0.75rem 1rem;
            }

            .films-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                border-top: 1px solid var(--cinema-border);
                padding: 0.65rem 1rem;
            }

            .films-table tbody td::before {
                content: attr(data-label) ": ";
                font-weight: 600;
                color: var(--cinema-muted);
            }
        }

        .counter-number {
            font-size: clamp(3rem, 7vw, 4.5rem);
            font-weight: 800;
            color: var(--cinema-navy);
            line-height: 1.1;
        }

        .site-footer {
            background-color: var(--cinema-navy);
            color: #cbd5e1;
            border-top: 3px solid var(--cinema-gold);
        }

        .footer-emblem-img {
            display: block;
            width: 100%;
            max-width: 240px;
            height: auto;
            margin-inline: auto;
            border-radius: 0.375rem;
        }

        .site-footer a {
            color: var(--cinema-gold);
        }

        .site-footer a:hover {
            color: #fde68a;
        }
    </style>
    @stack('styles')
</head>

<body>
    @section('header')
        <header class="site-header shadow-sm">
            <div class="header-banner">
                <div class="container text-center">
                    <a href="{{ url('/') }}" class="d-inline-block text-decoration-none">
                        <img
                            src="{{ asset('img/header.jpg') }}"
                            alt="Movies List - Catálogo de Películas"
                            width="1344"
                            height="756"
                            fetchpriority="high"
                            class="header-brand-img"
                        >
                    </a>
                </div>
            </div>

            <nav class="navbar navbar-expand-lg navbar-dark site-navbar" aria-label="Navegación principal">
                <div class="container">
                    <a class="navbar-brand" href="{{ url('/') }}">Movies List</a>
                    <button
                        class="navbar-toggler"
                        type="button"
                        data-toggle="collapse"
                        data-target="#mainNavbar"
                        aria-controls="mainNavbar"
                        aria-expanded="false"
                        aria-label="Mostrar menú de navegación"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="mainNavbar">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/filmout/oldFilms" @if(request()->is('filmout/oldFilms*')) aria-current="page" @endif>Pelis antiguas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/filmout/newFilms" @if(request()->is('filmout/newFilms*')) aria-current="page" @endif>Pelis nuevas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/filmout/filmsByYear" @if(request()->is('filmout/filmsByYear*')) aria-current="page" @endif>Por año</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/filmout/filmsByGenre" @if(request()->is('filmout/filmsByGenre*')) aria-current="page" @endif>Por género</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/filmout/sortFilms" @if(request()->is('filmout/sortFilms')) aria-current="page" @endif>Ordenadas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/filmout/countFilms" @if(request()->is('filmout/countFilms')) aria-current="page" @endif>Contador</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
    @show

    <main class="container py-5 flex-grow-1">
        @yield('content')
    </main>

    @section('footer')
        <footer class="site-footer py-4 mt-auto">
            <div class="container text-center">
                <img
                    src="{{ asset('img/footer.jpg') }}"
                    alt="Emblema de Movies List"
                    width="1344"
                    height="756"
                    loading="lazy"
                    class="footer-emblem-img mb-3"
                >
                <p class="mb-1 font-weight-bold text-white">Movies List &mdash; Gestión de Catálogo de Películas</p>
                <p class="small mb-0">
                    &copy; {{ date('Y') }} MP0613 Laravel &middot;
                    <a href="{{ url('/') }}">Inicio</a> &middot;
                    <a href="/filmout/sortFilms">Catálogo</a> &middot;
                    <a href="/filmout/countFilms">Contador</a>
                </p>
            </div>
        </footer>
    @show

    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->
    @stack('scripts')
</body>

</html>
