@extends('layouts.app')

@section('titre', 'Nouveau jeu')

@section('contenu')
    <h1>Nouveau jeu</h1>

    <form method="POST" action="{{ route('personnel.jeux.store') }}">
        @include('personnel.jeux._form')
        <button type="submit">Ajouter le jeu</button>
        <a href="{{ route('personnel.jeux.index') }}">Annuler</a>
    </form>
@endsection
