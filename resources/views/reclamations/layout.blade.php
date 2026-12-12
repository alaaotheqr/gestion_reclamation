
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Mes réclamations') — RéclaHub</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <x-barre-reclahub />

    <main class="container">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if(session('succes'))
            <div class="alert">{{ session('succes') }}</div>
        @endif

        @if(session('erreur'))
            <div class="alert err">{{ session('erreur') }}</div>
        @endif

        @if($errors->any())
            <div class="alert err">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="foot">
        RéclaHub — Gestion des réclamations
    </footer>

    <script src="{{ asset('js/glass.js') }}"></script>

</body>
</html>
