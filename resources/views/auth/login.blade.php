@extends('layouts.auth')

@section('content')
    <!-- Intégration du CSS Bootstrap -->
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: url("{{ asset('images/campnou.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            color: #ffffff;
        }

        #login .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        #login .container #login-row {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        #login .container #login-row #login-column {
            width: 100%;
            max-width: 600px;
        }

        #login .container #login-row #login-column #login-box {
            padding: 30px;
            background-color: rgba(0, 0, 0, 0.7);
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        #login .container #login-row #login-column #login-box h3 {
            text-align: center;
            color: #00ff00;
        }

        #login .container #login-row #login-column #login-box .form-group {
            margin-bottom: 20px;
        }

        #login .container #login-row #login-column #login-box .form-control {
            border-radius: 10px;
            padding: 10px;
            background-color: #f0f0f0;
            color: #333;
        }

        #login .container #login-row #login-column #login-box .form-control:focus {
            border-color: #00ff00;
            box-shadow: 0 0 5px rgba(0, 255, 0, 0.7);
        }

        #login .container #login-row #login-column #login-box input[type="submit"] {
            background-color: #00ff00;
            color: #333;
            border-radius: 10px;
            padding: 10px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        #login .container #login-row #login-column #login-box input[type="submit"]:hover {
            background-color: #009900;
        }

        #login .container #login-row #login-column #login-box .text-info {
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

        /* Lien inscription */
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

    <div id="login">
        <h3 class="text-center text-white pt-5">Connexion form</h3>
        <div class="container">
            <div id="login-row" class="row justify-content-center align-items-center">
                <div id="login-column" class="col-md-6">
                    <div id="login-box" class="col-md-12">
                        <form id="login-form" class="form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <h3 class="text-center text-info">Connexion</h3>

                            {{-- Message de session --}}
                            @if (session('status'))
                                <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-md text-sm font-medium">
                                    {{ session('status') }}
                                </div>
                            @endif

                            {{-- Email --}}
                            <div class="form-group">
                                <label for="email" class="text-info">Adresse e-mail :</label><br>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Mot de passe --}}
                            <div class="form-group">
                                <label for="password" class="text-info">Mot de passe :</label><br>
                                <input type="password" name="password" id="password" class="form-control" required>
                                @error('password')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Se souvenir de moi --}}
                            <div class="form-group">
                                <label for="remember-me" class="text-info"><span>Se souvenir de moi</span>
                                    <input id="remember-me" name="remember" type="checkbox">
                                </label><br>
                                <input type="submit" name="submit" class="btn btn-info btn-md" value="Se connecter">
                            </div>

                            <div id="register-link" class="text-right">
                                <a href="{{ route('register') }}" class="text-info">Pas encore de compte ? Inscris-toi ici</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
