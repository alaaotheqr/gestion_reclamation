
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des réclamations
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">
                        Mes réclamations attribuées
                    </h3>

                    @if(session('success'))
                        <div style="background-color: #dcfce7; color: #166534; padding: 12px; margin-bottom: 16px; border-radius: 8px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; margin-bottom: 16px; border-radius: 8px;">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if($reclamations->isEmpty())

                        <p class="text-gray-500">
                            Aucune réclamation ne vous est attribuée pour le moment.
                        </p>

                    @else

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">

                                <thead style="background-color: #f9fafb;">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Titre</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Auteur</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Catégorie</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Priorité</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Statut</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Date</th>
                                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-600">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200">

                                    @foreach($reclamations as $reclamation)

                                        <tr>
                                            <td class="px-4 py-3">
                                                {{ $reclamation->titre }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $reclamation->auteur->prenom ?? '' }}
                                                {{ $reclamation->auteur->name ?? '' }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $reclamation->categorie->nom ?? 'Non définie' }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $reclamation->priorite }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $reclamation->statut }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $reclamation->created_at->format('d/m/Y') }}
                                            </td>

                                            <td class="px-4 py-3">
                                                <div style="display: flex; flex-direction: column; align-items: center; gap: 10px;">

                                                    {{-- Modification du statut --}}
                                                    <form
                                                        action="{{ route('agent.reclamations.updateStatut', $reclamation->id) }}"
                                                        method="POST"
                                                        style="display: flex; flex-direction: column; align-items: center; gap: 10px;"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <select
                                                            name="statut"
                                                            style="width: 140px; padding: 9px; border: 1px solid #9ca3af; border-radius: 6px; background-color: white; color: #111827;"
                                                        >
                                                            <option value="en_cours" {{ $reclamation->statut == 'en_cours' ? 'selected' : '' }}>
                                                                En cours
                                                            </option>

                                                            <option value="resolue" {{ $reclamation->statut == 'resolue' ? 'selected' : '' }}>
                                                                Résolue
                                                            </option>

                                                            <option value="rejetee" {{ $reclamation->statut == 'rejetee' ? 'selected' : '' }}>
                                                                Rejetée
                                                            </option>
                                                        </select>

                                                        <button
                                                            type="submit"
                                                            style="background-color: #1d4ed8; color: white; padding: 12px 20px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; min-width: 150px;"
                                                        >
                                                            Modifier le statut
                                                        </button>
                                                    </form>

                                                    {{-- Voir les commentaires --}}
                                                    <button
                                                        type="button"
                                                        onclick="ouvrirCommentaires({{ $reclamation->id }})"
                                                        style="background-color: #047857; color: white; padding: 10px 15px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; min-width: 150px;"
                                                    >
                                                        Voir les commentaires
                                                        ({{ $reclamation->commentaires->count() }})
                                                    </button>

                                                    {{-- Voir l'historique --}}
                                                    <button
                                                        type="button"
                                                        onclick="ouvrirHistorique({{ $reclamation->id }})"
                                                        style="background-color: #7c3aed; color: white; padding: 10px 15px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; min-width: 150px;"
                                                    >
                                                        Voir l'historique
                                                        ({{ $reclamation->historiques->count() }})
                                                    </button>

                                                    {{-- Voir les détails --}}
                                                    <button
                                                        type="button"
                                                        onclick="ouvrirDetails({{ $reclamation->id }})"
                                                        style="background-color: #0e7490; color: white; padding: 10px 15px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; min-width: 150px;"
                                                    >
                                                        Voir les détails
                                                    </button>

                                                </div>
                                            </td>
                                        </tr>

                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        {{-- Fenêtres des commentaires --}}
                        @foreach($reclamations as $reclamation)

                            <div
                                id="commentModal-{{ $reclamation->id }}"
                                style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; padding: 20px;"
                            >
                                <div style="background-color: white; width: 100%; max-width: 650px; max-height: 85vh; overflow-y: auto; border-radius: 12px; padding: 25px;">

                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e5e7eb; padding-bottom: 15px;">
                                        <h3 style="font-size: 20px; font-weight: bold; color: #111827;">
                                            Commentaires
                                        </h3>

                                        <button
                                            type="button"
                                            onclick="fermerCommentaires({{ $reclamation->id }})"
                                            style="background-color: #fee2e2; color: #991b1b; padding: 8px 13px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer;"
                                        >
                                            Fermer ✕
                                        </button>
                                    </div>

                                    <p style="font-weight: bold; color: #374151; margin-bottom: 15px;">
                                        Réclamation : {{ $reclamation->titre }}
                                    </p>

                                    <div style="margin-bottom: 25px;">

                                        @forelse($reclamation->commentaires as $commentaire)

                                            <div style="background-color: #f3f4f6; padding: 15px; border-radius: 8px; margin-bottom: 12px;">

                                                <div style="display: flex; justify-content: space-between; gap: 10px; margin-bottom: 8px;">
                                                    <strong style="color: #1d4ed8;">
                                                        {{ $commentaire->auteur->prenom ?? '' }}
                                                        {{ $commentaire->auteur->name ?? 'Utilisateur' }}

                                                        @if($commentaire->est_reponse)
                                                            <span style="color: #047857; font-size: 12px;">
                                                                (Réponse)
                                                            </span>
                                                        @endif
                                                    </strong>

                                                    <span style="font-size: 12px; color: #6b7280;">
                                                        {{ $commentaire->created_at->format('d/m/Y H:i') }}
                                                    </span>
                                                </div>

                                                <p style="color: #374151; white-space: pre-wrap;">
                                                    {{ $commentaire->contenu }}
                                                </p>
                                            </div>

                                        @empty

                                            <p style="color: #6b7280; background-color: #f9fafb; padding: 15px; border-radius: 8px;">
                                                Aucun commentaire pour cette réclamation.
                                            </p>

                                        @endforelse
                                    </div>

                                    {{-- Formulaire de réponse --}}
                                    <div style="border-top: 1px solid #e5e7eb; padding-top: 20px;">

                                        <h4 style="font-size: 17px; font-weight: bold; margin-bottom: 12px; color: #111827;">
                                            Écrire une réponse
                                        </h4>

                                        <form
                                            action="{{ route('agent.reclamations.storeCommentaire', $reclamation->id) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <textarea
                                                name="contenu"
                                                required
                                                maxlength="2000"
                                                rows="4"
                                                placeholder="Écrivez votre réponse ici..."
                                                style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; color: #111827; resize: vertical;"
                                            >{{ old('contenu') }}</textarea>

                                            <button
                                                type="submit"
                                                style="background-color: #047857; color: white; padding: 12px 20px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; margin-top: 12px; width: 100%;"
                                            >
                                                Envoyer la réponse
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>

                        @endforeach

                        {{-- Fenêtres de l'historique --}}
                        @foreach($reclamations as $reclamation)

                            <div
                                id="historiqueModal-{{ $reclamation->id }}"
                                style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.6); z-index: 10000; align-items: center; justify-content: center; padding: 20px;"
                            >
                                <div style="background-color: white; width: 100%; max-width: 700px; max-height: 85vh; overflow-y: auto; border-radius: 12px; padding: 25px;">

                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e5e7eb; padding-bottom: 15px;">

                                        <h3 style="font-size: 20px; font-weight: bold; color: #111827;">
                                            Historique de la réclamation
                                        </h3>

                                        <button
                                            type="button"
                                            onclick="fermerHistorique({{ $reclamation->id }})"
                                            style="background-color: #fee2e2; color: #991b1b; padding: 8px 13px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer;"
                                        >
                                            Fermer ✕
                                        </button>
                                    </div>

                                    <p style="font-weight: bold; color: #374151; margin-bottom: 20px;">
                                        Réclamation : {{ $reclamation->titre }}
                                    </p>

                                    @forelse($reclamation->historiques->sortByDesc('created_at') as $historique)

                                        <div style="background-color: #f3f4f6; padding: 15px; border-radius: 8px; margin-bottom: 12px; border-left: 4px solid #7c3aed;">

                                            <p style="font-weight: bold; color: #374151; margin-bottom: 8px;">
                                                {{ $historique->action }}
                                            </p>

                                            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">

                                                <span style="font-size: 13px; color: #1d4ed8;">
                                                    Par :
                                                    {{ $historique->auteur->prenom ?? '' }}
                                                    {{ $historique->auteur->name ?? 'Utilisateur inconnu' }}
                                                </span>

                                                <span style="font-size: 12px; color: #6b7280;">
                                                    {{ $historique->created_at->format('d/m/Y à H:i') }}
                                                </span>

                                            </div>
                                        </div>

                                    @empty

                                        <p style="color: #6b7280; background-color: #f9fafb; padding: 15px; border-radius: 8px;">
                                            Aucun historique disponible pour cette réclamation.
                                        </p>

                                    @endforelse

                                </div>
                            </div>

                        @endforeach

                        {{-- Fenêtres des détails --}}
                        @foreach($reclamations as $reclamation)

                            <div
                                id="detailsModal-{{ $reclamation->id }}"
                                style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.6); z-index: 10001; align-items: center; justify-content: center; padding: 20px;"
                            >
                                <div style="background-color: white; width: 100%; max-width: 700px; max-height: 85vh; overflow-y: auto; border-radius: 12px; padding: 25px;">

                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e5e7eb; padding-bottom: 15px;">

                                        <h3 style="font-size: 20px; font-weight: bold; color: #111827;">
                                            Détails de la réclamation
                                        </h3>

                                        <button
                                            type="button"
                                            onclick="fermerDetails({{ $reclamation->id }})"
                                            style="background-color: #fee2e2; color: #991b1b; padding: 8px 13px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer;"
                                        >
                                            Fermer ✕
                                        </button>
                                    </div>

                                    <h4 style="font-size: 18px; font-weight: bold; color: #0e7490; margin-bottom: 18px;">
                                        {{ $reclamation->titre }}
                                    </h4>

                                    {{-- Informations générales --}}
                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 20px;">

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Auteur :</strong>
                                            <p>
                                                {{ $reclamation->auteur->prenom ?? '' }}
                                                {{ $reclamation->auteur->name ?? 'Non renseigné' }}
                                            </p>
                                        </div>

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Agent responsable :</strong>
                                            <p>
                                                {{ $reclamation->agent->prenom ?? '' }}
                                                {{ $reclamation->agent->name ?? 'Non attribué' }}
                                            </p>
                                        </div>

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Catégorie :</strong>
                                            <p>{{ $reclamation->categorie->nom ?? 'Non définie' }}</p>
                                        </div>

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Service :</strong>
                                            <p>{{ $reclamation->service->nom ?? 'Non défini' }}</p>
                                        </div>

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Priorité :</strong>
                                            <p>{{ $reclamation->priorite }}</p>
                                        </div>

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Statut :</strong>
                                            <p>{{ $reclamation->statut }}</p>
                                        </div>

                                        <div style="background-color: #f3f4f6; padding: 14px; border-radius: 8px;">
                                            <strong>Date de création :</strong>
                                            <p>{{ $reclamation->created_at->format('d/m/Y à H:i') }}</p>
                                        </div>

                                    </div>

                                    {{-- Description --}}
                                    <div style="margin-bottom: 22px;">
                                        <h4 style="font-weight: bold; color: #111827; margin-bottom: 8px;">
                                            Description
                                        </h4>

                                        <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 8px; color: #374151; white-space: pre-wrap;">
                                            {{ $reclamation->description ?: 'Aucune description disponible.' }}
                                        </div>
                                    </div>

                                    {{-- Pièces jointes --}}
                                    <div style="border-top: 1px solid #e5e7eb; padding-top: 18px;">

                                        <h4 style="font-weight: bold; color: #111827; margin-bottom: 12px;">
                                            Pièces jointes
                                        </h4>

                                        @forelse($reclamation->piecesJointes as $pieceJointe)

                                            <div style="background-color: #f3f4f6; padding: 12px; border-radius: 8px; margin-bottom: 10px;">

                                                <p style="font-weight: bold; color: #374151;">
                                                    {{ $pieceJointe->nom_fichier }}
                                                </p>

                                                <p style="font-size: 13px; color: #6b7280;">
                                                    Type : {{ $pieceJointe->type ?? 'Non précisé' }}
                                                </p>

                                                <a
                                                    href="{{ \Illuminate\Support\Facades\Storage::url($pieceJointe->chemin) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    style="display: inline-block; margin-top: 8px; color: #1d4ed8; text-decoration: underline;"
                                                >
                                                    Ouvrir la pièce jointe
                                                </a>

                                            </div>

                                        @empty

                                            <p style="color: #6b7280; background-color: #f9fafb; padding: 15px; border-radius: 8px;">
                                                Aucune pièce jointe pour cette réclamation.
                                            </p>

                                        @endforelse

                                    </div>

                                </div>
                            </div>

                        @endforeach

                    @endif

                </div>
            </div>

        </div>
    </div>

    {{-- JavaScript des fenêtres --}}
    <script>
        function ouvrirCommentaires(id) {
            const modal = document.getElementById('commentModal-' + id);

            if (modal) {
                modal.style.display = 'flex';
            }
        }

        function fermerCommentaires(id) {
            const modal = document.getElementById('commentModal-' + id);

            if (modal) {
                modal.style.display = 'none';
            }
        }

        function ouvrirHistorique(id) {
            const modal = document.getElementById('historiqueModal-' + id);

            if (modal) {
                modal.style.display = 'flex';
            }
        }

        function fermerHistorique(id) {
            const modal = document.getElementById('historiqueModal-' + id);

            if (modal) {
                modal.style.display = 'none';
            }
        }

        function ouvrirDetails(id) {
            const modal = document.getElementById('detailsModal-' + id);

            if (modal) {
                modal.style.display = 'flex';
            }
        }

        function fermerDetails(id) {
            const modal = document.getElementById('detailsModal-' + id);

            if (modal) {
                modal.style.display = 'none';
            }
        }

        // Fermer les fenêtres en cliquant à l'extérieur
        document.querySelectorAll(
            '[id^="commentModal-"], [id^="historiqueModal-"], [id^="detailsModal-"]'
        ).forEach(function(modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>

</x-app-layout>
