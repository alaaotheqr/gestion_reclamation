<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des réclamations</title>
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>

    <!-- Barre du haut -->
    <header class="navbar">
        <div class="logo">📋 GestRéclam</div>
        <nav>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-plein">Mon espace</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-vide">Se connecter</a>
                <a href="{{ route('register') }}" class="btn btn-plein">S'inscrire</a>
            @endauth
        </nav>
    </header>

    <!-- Partie principale -->
    <section class="hero">
        <h1>Gérez vos réclamations simplement</h1>
        <p>Déposez une réclamation, suivez son traitement et recevez une réponse rapidement, depuis une seule plateforme.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-plein btn-grand">Commencer</a>
        @endguest
    </section>

    <!-- Les 3 fonctionnalités -->
    <section class="cartes">
        <div class="carte">
            <div class="icone">📝</div>
            <h3>Déposer</h3>
            <p>Créez une réclamation en quelques clics et ajoutez une pièce jointe si besoin.</p>
        </div>
        <div class="carte">
            <div class="icone">🔍</div>
            <h3>Suivre</h3>
            <p>Consultez à tout moment l'état de votre demande et son historique.</p>
        </div>
        <div class="carte">
            <div class="icone">🔔</div>
            <h3>Être notifié</h3>
            <p>Recevez une notification dès que votre réclamation avance.</p>
        </div>
    </section>

    <!-- Pied de page -->
    <footer>
        <p>© {{ date('Y') }} GestRéclam – Projet de développement web</p>
    </footer>

</body>
</html>
