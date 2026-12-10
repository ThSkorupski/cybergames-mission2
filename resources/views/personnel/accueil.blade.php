@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')
    <h1>Tableau de bord</h1>

    <p>{{ $nbMachines }} machine(s) enregistrée(s), {{ $nbForfaits }} forfait(s) actif(s).</p>

    <ul class="tuiles">
        <li><a href="{{ route('personnel.clients.index') }}">Clients</a></li>
        <li><a href="{{ route('personnel.machines.index') }}">Machines</a> (<a href="{{ route('personnel.categories.index') }}">catégories</a>, <a href="{{ route('personnel.jeux.index') }}">jeux</a>)</li>
        <li><a href="{{ route('personnel.forfaits.index') }}">Forfaits</a></li>
        <li><a href="{{ route('personnel.vouchers.index') }}">Vouchers</a></li>
    </ul>
@endsection
