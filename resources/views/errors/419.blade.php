@extends('layouts.app')

@section('titre', 'Page expirée')

@section('contenu')
    <h1>Page expirée</h1>
    <p>La page est restée ouverte trop longtemps. Revenez en arrière, rechargez-la et réessayez.</p>
    <p><a href="{{ url('/') }}">Retour à l'accueil</a></p>
@endsection
