<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestion des utilisateurs
            </h2>
            <a href="{{ route('admin.utilisateurs.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Nouvel utilisateur
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Rôle</th>
                            <th class="px-4 py-3">Service</th>
                            <th class="px-4 py-3">Compte</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($utilisateurs as $utilisateur)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $utilisateur->nomComplet() }}</td>
                                <td class="px-4 py-3">{{ $utilisateur->email }}</td>
                                <td class="px-4 py-3">{{ $utilisateur->libelleRole() }}</td>
                                <td class="px-4 py-3">{{ $utilisateur->service?->nom ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    @if ($utilisateur->est_actif)
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Désactivé</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.utilisateurs.edit', $utilisateur) }}" class="text-indigo-600 hover:underline">Modifier</a>

                                    @if ($utilisateur->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.utilisateurs.actif', $utilisateur) }}" class="inline ms-3">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="{{ $utilisateur->est_actif ? 'text-red-600' : 'text-green-600' }} hover:underline">
                                                {{ $utilisateur->est_actif ? 'Désactiver' : 'Réactiver' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $utilisateurs->links() }}</div>
        </div>
    </div>
</x-app-layout>
