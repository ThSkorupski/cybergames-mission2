@extends('layouts.app')

@section('titre', 'Modifier un client')

@section('contenu')
    <h1>Modifier {{ $client->nomComplet() }}</h1>

    <form method="POST" action="{{ route('personnel.clients.update', $client) }}">
        @method('PUT')
        @include('personnel.clients._form')
        <button type="submit">Enregistrer</button>
        <a href="{{ route('personnel.clients.index') }}">Annuler</a>
    </form>
@endsection
