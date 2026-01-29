<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'AutoDrive')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Ton CSS custom éventuel -->
    <style>
        /* Empêche la dropdown d'être masquée sous d'autres éléments */
        .navbar { position: relative; z-index: 100; }
        .dropdown-menu { z-index: 99999 !important; position: absolute !important; }
        /* Images véhicules : dimensions uniformes */
        .vehicle-image-wrap img,
        .ratio img,
        .fx-card img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            padding: 0 !important;
            display: block !important;
            border-radius: inherit !important;
        }
    </style>
</head>
<body style="background:#f3f4f6;">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">AutoDrive</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                {{-- liens publics --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vehicles.index') }}">Véhicules</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('promotions') }}">Promotions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">À propos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('faq') }}">FAQ</a>
                </li>

                {{-- menu admin (visible seulement pour is_admin = 1) --}}
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminMenu"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Admin
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
                              
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.vehicles.index') }}">
                                        Véhicules
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.vehicles.create') }}">
                                        Ajouter un véhicule
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.reservations.index') }}">
                                        Réservations
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                        Utilisateurs
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endauth

                {{-- login / register / logout --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Se connecter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Créer un compte</a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reservations.my') }}">Mes réservations</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="nav-link btn btn-link p-0 m-0" type="submit">
                                Se déconnecter
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container mb-5">
    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-3">
    <small>&copy; {{ date('Y') }} AutoDrive - Agence de location de véhicules</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
