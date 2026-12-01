<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>-Le Bestiaire</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete">
        <nav>
            <span class="logo">Le Bestiaire</span>
            <a href="/">Accueil</a>
            <a href="/creatures">Capreas</a>
            <a href="/creatures/create">Ajouter un Caprea</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="pied">
        <p>&copy; BTS SIO SLAM- TP Laravel.</p>
    </footer>
</body>
</html>