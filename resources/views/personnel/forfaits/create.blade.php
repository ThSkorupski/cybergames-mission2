@extends('layouts.app')

@section('titre', 'Nouveau forfait')

@section('contenu')
    <h1>Nouveau forfait</h1>

    <form method="POST" action="{{ route('personnel.forfaits.store') }}">
        @include('personnel.forfaits._form')
        <button type="submit">Créer le forfait</button>
        <a href="{{ route('personnel.forfaits.index') }}">Annuler</a>
    </form>
@endsection
