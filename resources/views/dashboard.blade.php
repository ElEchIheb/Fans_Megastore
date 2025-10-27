<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-white leading-tight shadow-text">
            🏟️ Tableau de Bord - Fans Megastore
        </h2>
    </x-slot>

    <div class="py-12" style="background: url('{{ asset('images/campnou.jpg') }}') no-repeat center center fixed; background-size: cover;">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/90 dark:bg-gray-800/80 shadow-lg rounded-xl overflow-hidden backdrop-blur-sm hover:scale-[1.01] transition duration-300">
                <div class="p-8 text-center text-gray-800 dark:text-white">
                    <h3 class="text-2xl font-extrabold text-success mb-2">Bienvenue Iheb 👋</h3>
                    <p class="text-lg">Vous êtes connecté à votre espace personnel Fans Megastore. Ici, vous pouvez gérer vos produits, commandes et bien plus encore ⚽</p>

                    <hr class="my-6 border-t border-gray-300 dark:border-gray-600">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left text-sm">
                        <div class="p-4 bg-green-100 dark:bg-green-900 rounded-lg shadow-sm">
                            ✅ <strong>Connexion sécurisée :</strong> Vous êtes authentifié avec succès.
                        </div>
                        <div class="p-4 bg-blue-100 dark:bg-blue-900 rounded-lg shadow-sm">
                            📦 <strong>Dernières commandes :</strong> À venir dans le tableau de gestion.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .text-success {
            color: #28a745;
        }

        .shadow-text {
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.7);
        }
    </style>
</x-app-layout>
