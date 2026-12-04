<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes réclamations
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">N°</th>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Service</th>
                            <th class="px-4 py-3">Déposée le</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($reclamations as $reclamation)
                            <tr>
                                <td class="px-4 py-3">#{{ $reclamation->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $reclamation->titre }}</td>
                                <td class="px-4 py-3">{{ $reclamation->service?->nom ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $reclamation->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3"><x-badge-statut :statut="$reclamation->statut" /></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route(auth()->user()->role . '.suivi.show', $reclamation) }}" class="text-indigo-600 hover:underline">Suivre</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Vous n'avez pas encore déposé de réclamation.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $reclamations->links() }}</div>
        </div>
    </div>
</x-app-layout>
