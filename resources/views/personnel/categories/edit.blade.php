@extends('layouts.app')

@section('titre', 'Modifier une catégorie')

@section('contenu')
    <h1>Modifier {{ $categorie->libelle }}</h1>

    <form method="POST" action="{{ route('personnel.categories.update', $categorie) }}">
        @method('PUT')
        @include('personnel.categories._form')
        <button type="submit">Enregistrer</button>
        <a href="{{ route('personnel.categories.index') }}">Annuler</a>
    </form>
@endsection
