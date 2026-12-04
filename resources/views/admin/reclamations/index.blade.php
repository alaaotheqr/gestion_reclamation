<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Supervision des réclamations
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <!-- Filtres -->
            <form method="GET" action="{{ route('admin.reclamations.index') }}"
                  class="bg-white shadow-sm sm:rounded-lg p-4 mb-4 flex flex-wrap items-end gap-4">
                <div>
                    <x-input-label for="statut" value="Statut" />
                    <select id="statut" name="statut" class="block mt-1 border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Tous</option>
                        @foreach (\App\Models\Reclamation::STATUTS as $code => $libelle)
                            <option value="{{ $code }}" @selected(request('statut') === $code)>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="service_id" value="Service" />
                    <select id="service_id" name="service_id" class="block mt-1 border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Tous</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected((string) request('service_id') === (string) $service->id)>{{ $service->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="date_debut" value="Du" />
                    <x-text-input id="date_debut" class="block mt-1 text-sm" type="date" name="date_debut" :value="request('date_debut')" />
                </div>

                <div>
                    <x-input-label for="date_fin" value="Au" />
                    <x-text-input id="date_fin" class="block mt-1 text-sm" type="date" name="date_fin" :value="request('date_fin')" />
                </div>

                <div class="flex items-center gap-3">
                    <x-primary-button>Filtrer</x-primary-button>
                    <a href="{{ route('admin.reclamations.index') }}" class="text-sm text-gray-600 hover:underline">Réinitialiser</a>
                </div>
            </form>

            <!-- Tableau -->
            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">N°</th>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Demandeur</th>
                            <th class="px-4 py-3">Service</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($reclamations as $reclamation)
                            <tr>
                                <td class="px-4 py-3">#{{ $reclamation->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $reclamation->titre }}</td>
                                <td class="px-4 py-3">{{ $reclamation->auteur?->nomComplet() }}</td>
                                <td class="px-4 py-3">{{ $reclamation->service?->nom ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $reclamation->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <!-- Changement de statut directement depuis le tableau -->
                                    <form method="POST" action="{{ route('admin.reclamations.statut', $reclamation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="statut" onchange="this.form.submit()"
                                                class="border-gray-300 rounded-md shadow-sm text-sm py-1 focus:border-indigo-500 focus:ring-indigo-500">
                                            @foreach (\App\Models\Reclamation::STATUTS as $code => $libelle)
                                                <option value="{{ $code }}" @selected($reclamation->statut === $code)>{{ $libelle }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.reclamations.show', $reclamation) }}" class="text-indigo-600 hover:underline">Détail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Aucune réclamation ne correspond aux filtres.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $reclamations->links() }}</div>
        </div>
    </div>
</x-app-layout>
