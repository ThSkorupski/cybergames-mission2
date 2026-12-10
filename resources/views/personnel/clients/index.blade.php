@extends('layouts.app')

@section('titre', 'Clients')

@section('contenu')
    <h1>Clients</h1>

    <p><a class="bouton" href="{{ route('personnel.clients.create') }}">Nouveau client</a></p>

    @if ($clients->isEmpty())
        <p>Aucun client pour le moment.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Pseudo</th>
                    <th>E-mail</th>
                    <th>Inscrit le</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clients as $client)
                    <tr>
                        <td>{{ $client->nom }}</td>
                        <td>{{ $client->prenom }}</td>
                        <td>{{ $client->pseudo }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->created_at?->format('d/m/Y') }}</td>
                        <td>{{ $client->actif ? 'Actif' : 'Désactivé' }}</td>
                        <td>
                            <a href="{{ route('personnel.clients.edit', $client) }}">Modifier</a>
                            <a href="{{ route('personnel.vouchers.index', ['client' => $client->id]) }}">Vouchers</a>
                            <form method="POST" action="{{ route('personnel.clients.destroy', $client) }}" style="display:inline"
                                  onsubmit="return confirm('Supprimer ce client ? S\'il a des vouchers, son compte sera seulement désactivé.');">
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
