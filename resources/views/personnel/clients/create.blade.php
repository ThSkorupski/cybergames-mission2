@extends('layouts.app')

@section('titre', 'Nouveau client')

@section('contenu')
    <h1>Nouveau client</h1>

    <form method="POST" action="{{ route('personnel.clients.store') }}">
        @include('personnel.clients._form')
        <button type="submit">Créer le compte</button>
        <a href="{{ route('personnel.clients.index') }}">Annuler</a>
    </form>
@endsection
