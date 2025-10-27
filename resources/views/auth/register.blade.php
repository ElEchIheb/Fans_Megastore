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

        #register .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        #register .container #register-row {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        #register .container #register-row #register-column {
            width: 100%;
            max-width: 600px;
        }

        #register .container #register-row #register-column #register-box {
            padding: 30px;
            background-color: rgba(0, 0, 0, 0.7);
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        #register .container #register-row #register-column #register-box h3 {
            text-align: center;
            color: #00ff00;
        }

        #register .container #register-row #register-column #register-box .form-group {
            margin-bottom: 20px;
        }

        #register .container #register-row #register-column #register-box .form-control {
            border-radius: 10px;
            padding: 10px;
            background-color: #f0f0f0;
            color: #333;
        }

        #register .container #register-row #register-column #register-box .form-control:focus {
            border-color: #00ff00;
            box-shadow: 0 0 5px rgba(0, 255, 0, 0.7);
        }

        #register .container #register-row #register-column #register-box input[type="submit"] {
            background-color: #00ff00;
            color: #333;
            border-radius: 10px;
            padding: 10px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        #register .container #register-row #register-column #register-box input[type="submit"]:hover {
            background-color: #009900;
        }

        #register .container #register-row #register-column #register-box .text-info {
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

        /* Lien connexion */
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

    <div id="register">
        <h3 class="text-center text-white pt-5">Formulaire d'inscription</h3>
        <div class="container">
            <div id="register-row" class="row justify-content-center align-items-center">
                <div id="register-column" class="col-md-6">
                    <div id="register-box" class="col-md-12">
                        <form id="register-form" class="form" method="POST" action="{{ route('register') }}">
                            @csrf
                            <h3 class="text-center text-info">S'inscrire</h3>

                            {{-- Nom complet --}}
                            <div class="form-group">
                                <label for="name" class="text-info">Nom complet :</label><br>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="form-group">
                                <label for="email" class="text-info">Adresse e-mail :</label><br>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Mot de passe --}}
                            <div class="form-group">
                                <label for="password" class="text-info">Mot de passe :</label><br>
                                <input type="password" name="password" id="password" class="form-control" required>
                                @error('password')
                                    <span class="text-sm text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Confirmation du mot de passe --}}
                            <div class="form-group">
                                <label for="password_confirmation" class="text-info">Confirmer le mot de passe :</label><br>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                            </div>

                            {{-- CGU --}}
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label" for="terms">J'accepte les <a href="#">conditions d'utilisation</a></label>
                            </div>

                            {{-- Bouton inscription --}}
                            <div class="form-group">
                                <input type="submit" name="submit" class="btn btn-info btn-md btn-block" value="S'inscrire">
                            </div>

                            {{-- Lien vers la connexion --}}
                            <div id="register-link" class="text-right">
                                <a href="{{ route('login') }}" class="text-info">Déjà inscrit ? Connecte-toi ici</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
