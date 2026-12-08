<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $utilisateur->exists ? 'Modifier l\'utilisateur' : 'Nouvel utilisateur' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST"
                      action="{{ $utilisateur->exists ? route('admin.utilisateurs.update', $utilisateur) : route('admin.utilisateurs.store') }}"
                      x-data="{ role: '{{ old('role', $utilisateur->role) }}' }">
                    @csrf
                    @if ($utilisateur->exists)
                        @method('PUT')
                    @endif

                    <!-- Nom -->
                    <div>
                        <x-input-label for="name" value="Nom" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $utilisateur->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Prénom -->
                    <div class="mt-4">
                        <x-input-label for="prenom" value="Prénom" />
                        <x-text-input id="prenom" class="block mt-1 w-full" type="text" name="prenom" :value="old('prenom', $utilisateur->prenom)" required />
                        <x-input-error :messages="$errors->get('prenom')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div class="mt-4">
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $utilisateur->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Rôle -->
                    <div class="mt-4">
                        <x-input-label for="role" value="Rôle" />
                        <select id="role" name="role" x-model="role" required
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Choisir --</option>
                            <option value="admin">Administrateur</option>
                            <option value="agent">Agent</option>
                            <option value="employe">Employé</option>
                            <option value="client">Client (citoyen)</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <!-- Service (seulement pour un agent) -->
                    <div class="mt-4" x-show="role === 'agent'" style="display: none;">
                        <x-input-label for="service_id" value="Service de l'agent" />
                        <select id="service_id" name="service_id"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Choisir --</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((string) old('service_id', $utilisateur->service_id) === (string) $service->id)>{{ $service->nom }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('service_id')" class="mt-2" />
                    </div>

                    <!-- Mot de passe -->
                    <div class="mt-4">
                        <x-input-label for="password" value="Mot de passe" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" autocomplete="new-password" :required="! $utilisateur->exists" />
                        @if ($utilisateur->exists)
                            <p class="mt-1 text-xs text-gray-500">Laissez vide pour ne pas changer le mot de passe.</p>
                        @endif
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" autocomplete="new-password" />
                    </div>

                    <div class="flex items-center justify-end mt-6 gap-4">
                        <a href="{{ route('admin.utilisateurs.index') }}" class="text-sm text-gray-600 hover:underline">Annuler</a>
                        <x-primary-button>Enregistrer</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
