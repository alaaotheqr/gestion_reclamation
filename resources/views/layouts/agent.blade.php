
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Espace agent') — RéclaHub</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agent.css') }}">
</head>
<body>

    <x-barre-reclahub />

    <main class="container">
        @yield('content')
    </main>

    <script src="{{ asset('js/glass.js') }}"></script>

</body>
</html>
