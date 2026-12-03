@extends('layouts.app')

@section('titre', 'Modifier un jeu')

@section('contenu')
    <h1>Modifier {{ $jeu->titre }}</h1>

    <form method="POST" action="{{ route('personnel.jeux.update', $jeu) }}">
        @method('PUT')
        @include('personnel.jeux._form')
        <button type="submit">Enregistrer</button>
        <a href="{{ route('personnel.jeux.index') }}">Annuler</a>
    </form>
@endsection
