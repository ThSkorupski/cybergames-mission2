@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')
    <h1>Tableau de bord</h1>

    <p>{{ $nbMachines }} machine(s) enregistrée(s), {{ $nbForfaits }} forfait(s) actif(s).</p>

    <ul>
        <li>Clients (bientôt)</li>
        <li>Machines (bientôt)</li>
        <li>Forfaits (bientôt)</li>
        <li>Vouchers (bientôt)</li>
    </ul>
@endsection
