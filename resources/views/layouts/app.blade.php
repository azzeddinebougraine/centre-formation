<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>@yield('titre') - Centre de formation</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- <nav>
        <a href="/accueil">Accueil</a>
        <a href="/formations">Formations</a>
        <a href="/contact">Contact</a>
    </nav> -->
    <nav>
    <a href="{{ route('accueil') }}">Accueil</a>
    <a href="{{ route('formations.index') }}">Formations</a>
    <a href="{{ route('contact') }}">Contact</a>
</nav>

    @yield('contenu')

    <footer>
        <p>© Centre de formation 2026</p>
    </footer>
</body>
</html>