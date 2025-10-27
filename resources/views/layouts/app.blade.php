<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>🏟️ Fans Megastore ⚽</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS personnalisé -->
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            background: url("{{ asset('images/campnou.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            color: #ffffff;
        }

        main {
            flex: 1;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(0, 0, 0, 0.7);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand {
            font-size: 2rem;
            font-weight: bold;
            color: #00ff00;
        }
        .white-text {
    color: white;
}

        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #00ff00 !important;
        }

        /* Badge notification */
        .badge-notification {
            background-color: red;
            color: white;
            font-size: 0.75rem;
            padding: 0.2em 0.5em;
            border-radius: 50%;
            position: absolute;
            top: -5px;
            right: -10px;
        }

        /* Cart Badge */
        .nav-link.position-relative {
            display: inline-block;
        }

        /* Card Effect */
        .card {
            border: 2px solid #00ff00;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
            background-color: rgba(0, 0, 0, 0.7);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 10px 20px rgba(0, 255, 0, 0.6);
        }

        .card img {
            max-height: 200px;
            object-fit: cover;
        }

        .card-title, .card-text {
            color: #ffffff;
        }

        .card-footer {
            background-color: rgba(0, 0, 0, 0.5);
            color: #ffffff;
        }

        /* Footer */
        footer {
            background-color: rgba(0, 0, 0, 0.8);
            color: #ffffff;
            font-size: 0.9rem;
            padding: 2rem;
        }

        footer a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #00ff00;
        }

        footer .social-icons i {
            font-size: 1.5rem;
            margin-right: 15px;
            transition: color 0.3s ease;
        }

        footer .social-icons i:hover {
            color: #00ff00;
        }

        /* Alerts */
        .alert {
            background-color: rgba(0, 255, 0, 0.8);
            color: #000000;
            font-weight: bold;
        }

        .alert-danger {
            background-color: rgba(255, 0, 0, 0.8);
            color: #ffffff;
        }

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">🏟️ Fans Megastore ⚽</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-bar-chart"></i> Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Produits</a>
                            </li>
                        @elseif(auth()->user()->role === 'customer')
                            <li class="nav-item position-relative">
                                <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                    <i class="bi bi-cart"></i> Panier
                                    @php
                                        $cartCount = session('cart') ? count(session('cart')) : 0;
                                    @endphp
                                    @if($cartCount > 0)
                                        <span class="badge-notification">{{ $cartCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('products.index') }}"><i class="bi bi-bag"></i> Produits</a>
                            </li>
                            <li class="nav-item">
                                <span class="nav-link">⭐ Points : {{ Auth::user()->points ?? 0 }}</span>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle"></i> {{ Auth::user()->name }}</a>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">🚪 Déconnexion</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Inscription</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Notifications -->
    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container mt-3">
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Footer -->
    <footer>
            <p>&copy; {{ date('Y') }} 🏟️ Fans Megastore ⚽. Tous droits réservés.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
