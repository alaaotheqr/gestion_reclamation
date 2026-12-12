<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès refusé</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
    <section class="hero">
        <div style="margin-bottom:28px;font-size:28px"><x-logo fond="clair" /></div>
        <h1>⛔ Accès refusé</h1>
        <p>Vous n'avez pas les droits pour accéder à cette page.</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-plein btn-grand">Retour à mon espace</a>
    </section>
</body>
</html>