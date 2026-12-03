<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'CyberGames') – CyberGames</title>
</head>
<body>
    @auth
        <nav>
            <a href="{{ route('accueil') }}">Accueil</a>
            <span>{{ auth()->user()->nomComplet() }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        </nav>
    @endauth

    @if (session('succes'))
        <p role="status">{{ session('succes') }}</p>
    @endif

    <main>
        @yield('contenu')
    </main>
</body>
</html>
