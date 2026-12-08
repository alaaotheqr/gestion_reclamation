<!DOCTYPE html>
<html lang="fr">
<body style="font-family: Arial, sans-serif; color: #333;">
    <p>Bonjour {{ $reclamation->auteur->nomComplet() }},</p>

    <p>L'administration a répondu à votre réclamation <strong>« {{ $reclamation->titre }} »</strong> (n° {{ $reclamation->id }}) :</p>

    <blockquote style="border-left: 4px solid #ccc; margin: 10px 0; padding: 5px 15px; white-space: pre-line;">{{ $contenu }}</blockquote>

    <p>
        <a href="{{ route($reclamation->auteur->role . '.suivi.show', $reclamation->id) }}">Suivre ma réclamation</a>
    </p>

    <p>Cordialement,<br>{{ config('app.name') }}</p>
</body>
</html>
