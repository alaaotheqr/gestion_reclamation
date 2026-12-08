<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Réclamation #{{ $reclamation->id }}
            </h2>
            <a href="{{ route('admin.reclamations.index') }}" class="text-sm text-indigo-600 hover:underline">← Retour à la liste</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <!-- Détails -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-start justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $reclamation->titre }}</h3>
                    <x-badge-statut :statut="$reclamation->statut" />
                </div>

                <p class="mt-3 text-sm text-gray-700 whitespace-pre-line">{{ $reclamation->description }}</p>

                <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Demandeur</dt><dd class="font-medium">{{ $reclamation->auteur?->nomComplet() }} ({{ $reclamation->auteur?->email }})</dd></div>
                    <div><dt class="text-gray-500">Catégorie</dt><dd class="font-medium">{{ $reclamation->categorie?->nom ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Service</dt><dd class="font-medium">{{ $reclamation->service?->nom ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Agent</dt><dd class="font-medium">{{ $reclamation->agent?->nomComplet() ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Priorité</dt><dd class="font-medium">{{ ucfirst($reclamation->priorite) }}</dd></div>
                    <div><dt class="text-gray-500">Déposée le</dt><dd class="font-medium">{{ $reclamation->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>
            </div>

            <!-- Changer le statut -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Changer le statut</h3>

                <form method="POST" action="{{ route('admin.reclamations.statut', $reclamation) }}" class="flex items-end gap-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="statut" value="Nouveau statut" />
                        <select id="statut" name="statut" class="block mt-1 border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach (\App\Models\Reclamation::STATUTS as $code => $libelle)
                                <option value="{{ $code }}" @selected($reclamation->statut === $code)>{{ $libelle }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('statut')" class="mt-2" />
                    </div>

                    <x-primary-button>Enregistrer</x-primary-button>
                </form>
            </div>

            <!-- Répondre -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Répondre au demandeur</h3>

                <form method="POST" action="{{ route('admin.reclamations.reponse', $reclamation) }}">
                    @csrf

                    <textarea name="contenu" rows="4" required
                              class="block w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder="Votre réponse...">{{ old('contenu') }}</textarea>
                    <x-input-error :messages="$errors->get('contenu')" class="mt-2" />

                    <div class="mt-3">
                        <x-primary-button>Envoyer la réponse</x-primary-button>
                    </div>
                </form>
            </div>

            @include('suivi.partials.historique-reponses')
        </div>
    </div>
</x-app-layout>
