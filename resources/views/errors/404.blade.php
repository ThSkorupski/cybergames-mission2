@extends('layouts.app')

@section('titre', 'Page introuvable')

@section('contenu')
    <h1>Page introuvable</h1>
    <p>La page demandée n'existe pas.</p>
    <p><a href="{{ url('/') }}">Retour à l'accueil</a></p>
@endsection
