@extends('layouts.app')

@section('titre', 'Accès refusé')

@section('contenu')
    <h1>Accès refusé</h1>
    <p>Vous n'avez pas les droits pour voir cette page.</p>
    <p><a href="{{ url('/') }}">Retour à l'accueil</a></p>
@endsection
