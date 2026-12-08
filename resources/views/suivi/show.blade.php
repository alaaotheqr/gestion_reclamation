<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Suivi de la réclamation #{{ $reclamation->id }}
            </h2>
            <a href="{{ route(auth()->user()->role . '.suivi.index') }}" class="text-sm text-indigo-600 hover:underline">← Retour à la liste</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <!-- Etat de la demande -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-start justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $reclamation->titre }}</h3>
                    <x-badge-statut :statut="$reclamation->statut" />
                </div>

                <p class="mt-3 text-sm text-gray-700 whitespace-pre-line">{{ $reclamation->description }}</p>

                <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Catégorie</dt><dd class="font-medium">{{ $reclamation->categorie?->nom ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Service</dt><dd class="font-medium">{{ $reclamation->service?->nom ?? 'Pas encore attribuée' }}</dd></div>
                    <div><dt class="text-gray-500">Priorité</dt><dd class="font-medium">{{ ucfirst($reclamation->priorite) }}</dd></div>
                    <div><dt class="text-gray-500">Déposée le</dt><dd class="font-medium">{{ $reclamation->created_at->format('d/m/Y H:i') }}</dd></div>
                    <div><dt class="text-gray-500">Agent</dt><dd class="font-medium">{{ $reclamation->agent?->nomComplet() ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Dernière mise à jour</dt><dd class="font-medium">{{ $reclamation->updated_at->format('d/m/Y H:i') }}</dd></div>
                </dl>
            </div>

            @include('suivi.partials.historique-reponses')
        </div>
    </div>
</x-app-layout>
