@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
    <div class="etroit">
    <h1>Connexion</h1>

    @if ($errors->any())
        <div role="alert">
            @foreach ($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <p>
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </p>
        <p>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </p>

        <button type="submit">Se connecter</button>
    </form>
    </div>
@endsection
