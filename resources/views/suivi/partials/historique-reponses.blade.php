{{-- Variables attendues : $historiques et $reponses --}}

<!-- Historique des changements de statut -->
<div class="bg-white shadow-sm sm:rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Historique</h3>

    <ol class="relative border-s border-gray-200 ms-2">
        @forelse ($historiques as $historique)
            <li class="mb-6 ms-4">
                <span class="absolute -start-1.5 mt-1.5 h-3 w-3 rounded-full border border-white bg-indigo-500"></span>
                <time class="text-xs text-gray-400">{{ $historique->created_at->format('d/m/Y H:i') }}</time>
                <p class="text-sm font-medium text-gray-800">{{ $historique->actionLisible() }}</p>
                <p class="text-xs text-gray-500">par {{ $historique->auteur?->nomComplet() }}</p>
            </li>
        @empty
            <li class="ms-4 text-sm text-gray-500">Aucun historique pour le moment.</li>
        @endforelse
    </ol>
</div>

<!-- Réponses de l'administration -->
<div class="bg-white shadow-sm sm:rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Réponses de l'administration</h3>

    @forelse ($reponses as $reponse)
        <div class="mb-4 rounded-md border border-gray-200 p-4">
            <div class="flex justify-between text-xs text-gray-500 mb-2">
                <span>{{ $reponse->auteur?->nomComplet() }}</span>
                <span>{{ $reponse->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <p class="text-sm text-gray-800 whitespace-pre-line">{{ $reponse->contenu }}</p>
        </div>
    @empty
        <p class="text-sm text-gray-500">Aucune réponse pour le moment.</p>
    @endforelse
</div>
