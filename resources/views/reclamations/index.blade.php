
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes réclamations
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- En-tête de la page -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Mes réclamations
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Consultez et suivez vos réclamations.
                    </p>
                </div>

                <button type="button"
                    class="bg-blue-600 hover:bg-blue-700 text-white
                           px-5 py-3 rounded-lg font-medium">
                    + Soumettre une réclamation
                </button>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                <div class="bg-white p-5 rounded-xl shadow-sm border">
                    <p class="text-gray-500">Total des réclamations</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">3</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border">
                    <p class="text-gray-500">En attente</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">1</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border">
                    <p class="text-gray-500">En cours</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">1</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border">
                    <p class="text-gray-500">Résolues</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">1</p>
                </div>

            </div>

            <!-- Recherche et filtres -->
            <div class="bg-white rounded-xl shadow-sm border p-5 mb-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <input type="search"
                        id="recherche"
                        placeholder="Rechercher une réclamation..."
                        class="border-gray-300 rounded-lg w-full">

                    <select id="filtreStatut"
                        class="border-gray-300 rounded-lg w-full">

                        <option value="">Tous les statuts</option>
                        <option value="En attente">En attente</option>
                        <option value="En cours">En cours</option>
                        <option value="Résolue">Résolue</option>

                    </select>

                    <button type="button"
                        id="reinitialiser"
                        class="border border-gray-300 rounded-lg
                               px-4 py-2 hover:bg-gray-100">
                        Réinitialiser
                    </button>

                </div>
            </div>

            <!-- Tableau des réclamations -->
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

                <div class="p-5 border-b">
                    <h3 class="text-lg font-semibold">
                        Liste des réclamations
                    </h3>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left"
                           id="tableReclamations">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4">Référence</th>
                                <th class="p-4">Objet</th>
                                <th class="p-4">Catégorie</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Statut</th>
                                <th class="p-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            <tr class="hover:bg-gray-50"
                                data-statut="En attente">

                                <td class="p-4 font-semibold text-blue-600">
                                    REC-001
                                </td>
                                <td class="p-4">Problème de connexion</td>
                                <td class="p-4">Informatique</td>
                                <td class="p-4">25/11/2026</td>

                                <td class="p-4">
                                    <span class="bg-yellow-100 text-yellow-700
                                                 px-3 py-1 rounded-full">
                                        En attente
                                    </span>
                                </td>

                                <td class="p-4">
                                    <button type="button" class="text-blue-600">
                                        Consulter
                                    </button>
                                </td>

                            </tr>

                            <tr class="hover:bg-gray-50"
                                data-statut="En cours">

                                <td class="p-4 font-semibold text-blue-600">
                                    REC-002
                                </td>
                                <td class="p-4">Demande de matériel</td>
                                <td class="p-4">Logistique</td>
                                <td class="p-4">26/11/2026</td>

                                <td class="p-4">
                                    <span class="bg-blue-100 text-blue-700
                                                 px-3 py-1 rounded-full">
                                        En cours
                                    </span>
                                </td>

                                <td class="p-4">
                                    <button type="button" class="text-blue-600">
                                        Consulter
                                    </button>
                                </td>

                            </tr>

                            <tr class="hover:bg-gray-50"
                                data-statut="Résolue">

                                <td class="p-4 font-semibold text-blue-600">
                                    REC-003
                                </td>
                                <td class="p-4">Erreur administrative</td>
                                <td class="p-4">Administration</td>
                                <td class="p-4">27/11/2026</td>

                                <td class="p-4">
                                    <span class="bg-green-100 text-green-700
                                                 px-3 py-1 rounded-full">
                                        Résolue
                                    </span>
                                </td>

                                <td class="p-4">
                                    <button type="button" class="text-blue-600">
                                        Consulter
                                    </button>
                                </td>

                            </tr>

                        </tbody>
                    </table>

                    <p id="aucunResultat"
                       class="hidden text-center text-gray-500 p-6">
                        Aucune réclamation trouvée.
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script>
        const recherche = document.getElementById('recherche');
        const filtreStatut = document.getElementById('filtreStatut');
        const reinitialiser = document.getElementById('reinitialiser');
        const lignes = document.querySelectorAll(
            '#tableReclamations tbody tr'
        );

        function filtrerReclamations() {
            const texte = recherche.value.toLowerCase().trim();
            const statut = filtreStatut.value;
            let nombreVisible = 0;

            lignes.forEach(ligne => {
                const correspondTexte =
                    ligne.textContent.toLowerCase().includes(texte);

                const correspondStatut =
                    statut === '' || ligne.dataset.statut === statut;

                const visible = correspondTexte && correspondStatut;

                ligne.style.display = visible ? '' : 'none';

                if (visible) nombreVisible++;
            });

            document.getElementById('aucunResultat')
                .classList.toggle('hidden', nombreVisible !== 0);
        }

        recherche.addEventListener('input', filtrerReclamations);
        filtreStatut.addEventListener('change', filtrerReclamations);

        reinitialiser.addEventListener('click', () => {
            recherche.value = '';
            filtreStatut.value = '';
            filtrerReclamations();
        });
    </script>

</x-app-layout>
