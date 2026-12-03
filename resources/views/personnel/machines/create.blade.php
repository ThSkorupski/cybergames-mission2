@extends('layouts.app')

@section('titre', 'Nouvelle machine')

@section('contenu')
    <h1>Nouvelle machine</h1>

    <form method="POST" action="{{ route('personnel.machines.store') }}">
        @include('personnel.machines._form')
        <button type="submit">Créer la machine</button>
        <a href="{{ route('personnel.machines.index') }}">Annuler</a>
    </form>
@endsection
