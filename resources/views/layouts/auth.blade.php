<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>🏟️ Fans Megastore ⚽</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Tailwind & Assets -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Style global -->
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: url("{{ asset('images/campnou.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Inter', sans-serif;
            color: #ffffff;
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
            text-decoration: none;
        }

        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: color 0.3s ease;
            text-decoration: none;
        }

        .nav-link:hover {
            color: #00ff00 !important;
        }

        /* Main content */


        

        h3 {
            text-align: center;
            color: #00ff00;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
            background-color: #f0f0f0;
            color: #333;
        }

        .form-control:focus {
            border-color: #00ff00;
            box-shadow: 0 0 5px rgba(0, 255, 0, 0.7);
        }

        input[type="submit"] {
            background-color: #00ff00;
            color: #333;
            border-radius: 10px;
            padding: 10px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #009900;
        }

        .text-info {
            color: #00ff00 !important;
        }

        .alert {
            background-color: rgba(0, 255, 0, 0.8);
            color: #000;
            font-weight: bold;
        }

        .alert-danger {
            background-color: rgba(255, 0, 0, 0.8);
            color: #fff;
        }

        #register-link {
            text-align: right;
        }

        #register-link a {
            color: #00ff00;
            text-decoration: none;
        }

        #register-link a:hover {
            color: #009900;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="navbar-brand">🏟️ Fans Megastore ⚽</a>
        <a href="{{ route('home') }}" class="nav-link">Retour à la boutique</a>
    </nav>

    <!-- Contenu principal -->
    <main>
        <div class="auth-box">
            @yield('content')
        </div>
    </main>

</body>
</html>
