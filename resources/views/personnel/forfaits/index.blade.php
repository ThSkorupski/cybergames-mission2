@extends('layouts.app')

@section('titre', 'Forfaits')

@section('contenu')
    <h1>Forfaits</h1>

    <p><a class="bouton" href="{{ route('personnel.forfaits.create') }}">Nouveau forfait</a></p>

    @if ($forfaits->isEmpty())
        <p>Aucun forfait pour le moment.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr><th>Nom</th><th>Durée</th><th>Prix</th><th>Catégorie</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($forfaits as $forfait)
                    <tr>
                        <td>{{ $forfait->nom }}</td>
                        <td>{{ $forfait->dureeLisible() }}</td>
                        <td>{{ number_format((float) $forfait->prix, 2, ',', ' ') }} €</td>
                        <td>{{ $forfait->categorie->libelle }}</td>
                        <td>{{ $forfait->actif ? 'Actif' : 'Archivé' }}</td>
                        <td>
                            <a href="{{ route('personnel.forfaits.edit', $forfait) }}">Modifier</a>
                            <form method="POST" action="{{ route('personnel.forfaits.destroy', $forfait) }}" style="display:inline"
                                  onsubmit="return confirm('Supprimer ce forfait ? S\'il a déjà des vouchers, il sera seulement archivé.');">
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
