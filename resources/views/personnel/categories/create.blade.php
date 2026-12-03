@extends('layouts.app')

@section('titre', 'Nouvelle catégorie')

@section('contenu')
    <h1>Nouvelle catégorie</h1>

    <form method="POST" action="{{ route('personnel.categories.store') }}">
        @include('personnel.categories._form')
        <button type="submit">Créer la catégorie</button>
        <a href="{{ route('personnel.categories.index') }}">Annuler</a>
    </form>
@endsection
