<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Le Bestiaire</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete">
        <nav>
            <span class="logo">Le Bestiaire</span>
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('creatures.index') }}">Capreas</a>
            <a href="{{ route('creatures.create') }}">Ajouter un Caprea</a>
        </nav>
    </header>

    <main>
        @if (session('succes'))
            <div class="alerte alerte-succes">{{ session('succes') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="pied">
        <p>&copy; BTS SIO SLAM - TP Laravel.</p>
    </footer>
</body>
</html>
