<!DOCTYPE html>
<html lang="fr">
<body style="font-family: Arial, sans-serif; color: #333;">
    <p>Bonjour {{ $reclamation->auteur->nomComplet() }},</p>

    <p>Le statut de votre réclamation <strong>« {{ $reclamation->titre }} »</strong> (n° {{ $reclamation->id }}) a changé :</p>

    <p>
        {{ \App\Models\Reclamation::STATUTS[$ancienStatut] ?? $ancienStatut }}
        &rarr;
        <strong>{{ \App\Models\Reclamation::STATUTS[$nouveauStatut] ?? $nouveauStatut }}</strong>
    </p>

    <p>
        <a href="{{ route($reclamation->auteur->role . '.suivi.show', $reclamation->id) }}">Suivre ma réclamation</a>
    </p>

    <p>Cordialement,<br>{{ config('app.name') }}</p>
</body>
</html>
