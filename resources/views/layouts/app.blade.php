<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Gestion des Trésors du Bénin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Styles personnalisés pour améliorer l'apparence */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Ajout pour l'image de fond */
            background-image: url('chemin/vers/votre/image.jpg');
            /* Assurez-vous que le chemin est correct */
            background-size: cover;
            /* Pour couvrir toute la page */
            background-position: center;
            /* Pour centrer l'image */
            background-repeat: no-repeat;
            /* Pour éviter la répétition de l'image */
        }

        #app {
            flex: 1;
        }

        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #eee;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #007bff;
            display: flex;
            align-items: center;
        }

        .navbar-toggler {
            border: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(0, 123, 255, 0.7)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-collapse {
            justify-content: flex-end;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .navbar-nav .nav-item {
            margin-left: 1rem;
        }

        .navbar-nav .nav-link {
            color: #333;
            transition: color 0.3s ease;
            display: block;
            padding: 0.5rem 0;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff;
        }

        .container {
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding: 1.5rem;
        }

        main.py-4 {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .footer {
            background-color: #f8f9fa !important;
            border-top: 1px solid #eee;
            padding: 1rem 0;
            color: #777;
            text-align: center;
        }

        .footer p {
            margin-bottom: 0;
        }

        .navbar-nav .nav-item .active {
            font-weight: bold;
            color: #28a745;
        }

        .navbar-nav .nav-link i {
            margin-right: 0.5rem;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-light shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ route('accueil.index') }}">
                    <i class="bi bi-bank me-2"></i> Gestion des Trésors du Bénin
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('accueil.index') ? 'active' : '' }}"
                                href="{{ route('accueil.index') }}">
                                <i class="bi bi-house-door me-1"></i> Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('oeuvre.index') ? 'active' : '' }}"
                                href="{{ route('oeuvre.index') }}">
                                <i class="bi bi-collection me-1"></i> Liste des Oeuvres
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('artiste.index') ? 'active' : '' }}"
                                href="{{ route('artiste.index') }}">
                                <i class="bi bi-palette me-1"></i> Voir les Artistes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categorie.index') ? 'active' : '' }}"
                                href="{{ route('categorie.index') }}">
                                <i class="bi bi-tags me-1"></i> Voir les Catégories
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>

        <footer class="bg-light py-3 mt-4 text-center footer">
            <div class="container">
                <p>&copy; {{ date('Y') }} - Gestion des Trésors du Bénin <i class="bi bi-flag-fill text-success"></i>
                </p>
            </div>
        </footer>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
</body>

</html>