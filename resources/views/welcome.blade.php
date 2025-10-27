@extends('layouts.app')

@section('content')
<div class="container-fluid p-0 position-relative">

    {{-- Overlay sombre sur le fond --}}
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75" style="z-index: 0;"></div>

    {{-- Message de bienvenue --}}
    <div class="container text-center text-white py-5 position-relative" style="z-index: 1;">
        <h1 class="display-3 fw-bold text-success shadow-text">🏟️ Fans Megastore ⚽</h1>
        <p class="lead fs-4">Tout pour les passionnés du ballon rond ! Maillots, accessoires & plus !</p>
        <a href="{{ route('products.index') }}" class="btn btn-success btn-lg rounded-pill px-5">Voir les produits</a>
    </div>

    {{-- Nouveautés --}}
    <div class="container position-relative" style="z-index: 1;">
        <h2 class="text-center text-white fw-bold mb-4">🔥 Nouveautés Football</h2>
        <div class="row mb-5">
            @foreach($latestProducts as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow football-card text-dark rounded-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top rounded-top-4" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body bg-white rounded-bottom-4">
                        <h5 class="card-title fw-bold text-success">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->description, 60) }}</p>
                        <span class="badge bg-dark fs-6 mb-2">{{ $product->price }} DT</span>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-success btn-sm rounded-pill">Voir</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Témoignages --}}
        <h2 class="text-center text-white fw-bold mb-4">💬 Avis des Fans</h2>
        <div class="row mb-5 text-white">
            @foreach([['Meriem K.', 'Le maillot que j’ai reçu est magnifique, top qualité !'],
                      ['Ali B.', 'Commande livrée en 2 jours, je recommande !'],
                      ['Ines D.', 'Un paradis pour les fans de foot ❤️']] as [$auteur, $texte])
                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-success bg-opacity-75 shadow-sm text-center">
                        <p class="mb-2 fst-italic">"{{ $texte }}"</p>
                        <footer class="fw-bold">— {{ $auteur }}</footer>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pourquoi nous choisir --}}
        <h2 class="text-center text-white fw-bold mb-4">💚 Pourquoi choisir Fans Megastore ?</h2>
        <div class="row text-center text-white mb-5">
            <div class="col-md-4">
                <div class="p-4 border rounded-4 border-success bg-dark bg-opacity-50">
                    <i class="bi bi-credit-card fs-1 text-success"></i>
                    <p class="mt-2 fw-bold">Paiement 100% sécurisé</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded-4 border-success bg-dark bg-opacity-50">
                    <i class="bi bi-truck fs-1 text-success"></i>
                    <p class="mt-2 fw-bold">Livraison rapide dans tout le pays</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded-4 border-success bg-dark bg-opacity-50">
                    <i class="bi bi-chat-dots fs-1 text-success"></i>
                    <p class="mt-2 fw-bold">Support fans 24/7</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STYLE --}}
<style>
    body {
        background: url("{{ asset('images/campnou.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', sans-serif;
    }

    .football-card {
        transition: all 0.3s ease;
    }

    .football-card:hover {
        transform: translateY(-5px) scale(1.03);
        box-shadow: 0 0 20px rgba(40, 167, 69, 0.5);
    }

    .shadow-text {
        text-shadow: 2px 2px 8px #000;
    }
</style>
@endsection
