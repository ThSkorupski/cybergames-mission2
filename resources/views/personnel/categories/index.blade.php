@extends('layouts.app')

@section('titre', 'Catégories de machines')

@section('contenu')
    <h1>Catégories de machines</h1>

    <p>
        <a class="bouton" href="{{ route('personnel.categories.create') }}">Nouvelle catégorie</a>
        · <a href="{{ route('personnel.machines.index') }}">Retour aux machines</a>
    </p>

    @if ($categories->isEmpty())
        <p>Aucune catégorie pour le moment.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr><th>Libellé</th><th>Description</th><th>Machines</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($categories as $categorie)
                    <tr>
                        <td>{{ $categorie->libelle }}</td>
                        <td>{{ $categorie->description }}</td>
                        <td>{{ $categorie->machines_count }}</td>
                        <td>
                            <a href="{{ route('personnel.categories.edit', $categorie) }}">Modifier</a>
                            <form method="POST" action="{{ route('personnel.categories.destroy', $categorie) }}" style="display:inline"
                                  onsubmit="return confirm('Supprimer cette catégorie ?');">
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
