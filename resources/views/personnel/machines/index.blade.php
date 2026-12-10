@extends('layouts.app')

@section('titre', 'Machines')

@section('contenu')
    <h1>Machines</h1>

    <p>
        <a class="bouton" href="{{ route('personnel.machines.create') }}">Nouvelle machine</a>
        · <a href="{{ route('personnel.categories.index') }}">Catégories</a>
        · <a href="{{ route('personnel.jeux.index') }}">Jeux</a>
    </p>

    @if ($machines->isEmpty())
        <p>Aucune machine pour le moment.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr><th>Nom</th><th>Catégorie</th><th>Statut</th><th>Jeux</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($machines as $machine)
                    <tr>
                        <td>{{ $machine->nom }}</td>
                        <td>{{ $machine->categorie->libelle }}</td>
                        <td>
                            @if ($machine->voucherEnCours)
                                Occupée jusqu'à {{ $machine->voucherEnCours->date_fin->format('H:i') }}
                            @else
                                {{ $machine->statut->libelle() }}
                            @endif
                        </td>
                        <td>{{ $machine->jeux->pluck('titre')->implode(', ') }}</td>
                        <td>
                            <a href="{{ route('personnel.machines.edit', $machine) }}">Modifier</a>
                            <form method="POST" action="{{ route('personnel.machines.destroy', $machine) }}" style="display:inline"
                                  onsubmit="return confirm('Supprimer cette machine ? Si elle a déjà servi, elle sera seulement mise hors service.');">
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
