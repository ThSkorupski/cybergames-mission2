@extends('layouts.app')

@section('titre', 'Mon espace')

@section('contenu')
    <h1>Bonjour {{ auth()->user()->prenom }}</h1>

    <h2>Mes vouchers</h2>
    <p>L'affichage de vos vouchers arrive bientôt.</p>
@endsection
