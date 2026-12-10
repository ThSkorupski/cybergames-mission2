@extends('layouts.app')

@section('titre', 'Jeux')

@section('contenu')
    <h1>Jeux</h1>

    <p>
        <a class="bouton" href="{{ route('personnel.jeux.create') }}">Nouveau jeu</a>
        · <a href="{{ route('personnel.machines.index') }}">Retour aux machines</a>
    </p>

    @if ($jeux->isEmpty())
        <p>Aucun jeu pour le moment.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr><th>Titre</th><th>Éditeur</th><th>Machines</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($jeux as $jeu)
                    <tr>
                        <td>{{ $jeu->titre }}</td>
                        <td>{{ $jeu->editeur }}</td>
                        <td>{{ $jeu->machines_count }}</td>
                        <td>
                            <a href="{{ route('personnel.jeux.edit', $jeu) }}">Modifier</a>
                            <form method="POST" action="{{ route('personnel.jeux.destroy', $jeu) }}" style="display:inline"
                                  onsubmit="return confirm('Supprimer ce jeu ? Il sera retiré de toutes les machines.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
@endsection
