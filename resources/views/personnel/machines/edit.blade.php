@extends('layouts.app')

@section('titre', 'Modifier une machine')

@section('contenu')
    <h1>Modifier {{ $machine->nom }}</h1>

    <form method="POST" action="{{ route('personnel.machines.update', $machine) }}">
        @method('PUT')
        @include('personnel.machines._form')
        <button type="submit">Enregistrer</button>
        <a href="{{ route('personnel.machines.index') }}">Annuler</a>
    </form>
@endsection
