<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'CyberGames') – CyberGames</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav>
        @auth
            <a href="{{ route('accueil') }}">Accueil</a>
            @if (auth()->user()->estPersonnel())
                <a href="{{ route('personnel.clients.index') }}">Clients</a>
                <a href="{{ route('personnel.machines.index') }}">Machines</a>
                <a href="{{ route('personnel.forfaits.index') }}">Forfaits</a>
                <a href="{{ route('personnel.vouchers.index') }}">Vouchers</a>
            @endif
            <span>{{ auth()->user()->nomComplet() }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        @else
            <a href="{{ route('login') }}">CyberGames</a>
        @endauth
        </nav>
    </header>

    @if (session('succes'))
        <p role="status">{{ session('succes') }}</p>
    @endif

    @if (session('erreur'))
        <p role="alert">{{ session('erreur') }}</p>
    @endif

    <main>
        @yield('contenu')
    </main>

    <footer>CyberGames Arras – gestion du cybercafé</footer>
</body>
</html>
