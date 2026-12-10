@extends('layouts.app')

@section('titre', 'Modifier un forfait')

@section('contenu')
    <h1>Modifier {{ $forfait->nom }}</h1>

    <form method="POST" action="{{ route('personnel.forfaits.update', $forfait) }}">
        @method('PUT')
        @include('personnel.forfaits._form')
        <button type="submit">Enregistrer</button>
        <a href="{{ route('personnel.forfaits.index') }}">Annuler</a>
    </form>
@endsection
