@extends('layouts.app')

@section('titre', 'Vouchers')

@section('contenu')
    <h1>{{ $client ? 'Vouchers de '.$client->nomComplet() : 'Vouchers' }}</h1>

    <p>
        <a class="bouton" href="{{ route('personnel.vouchers.create', $client ? ['client' => $client->id] : []) }}">Attribuer des vouchers</a>
        @if ($client)
            · <a href="{{ route('personnel.vouchers.index') }}">Voir tous les vouchers</a>
        @endif
    </p>

    @if ($vouchers->isEmpty())
        <p>Aucun voucher pour le moment.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Code</th><th>Client</th><th>Forfait</th><th>Durée</th><th>Catégorie</th>
                    <th>Attribué le</th><th>Par</th><th>Statut</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vouchers as $voucher)
                    <tr>
                        <td>{{ $voucher->code }}</td>
                        <td><a href="{{ route('personnel.vouchers.index', ['client' => $voucher->client_id]) }}">{{ $voucher->client->nomComplet() }}</a></td>
                        <td>{{ $voucher->forfait->nom }}</td>
                        <td>{{ $voucher->dureeLisible() }}</td>
                        <td>{{ $voucher->categorie->libelle }}</td>
                        <td>{{ $voucher->date_attribution->format('d/m/Y H:i') }}</td>
                        <td>{{ $voucher->attribuePar->nomComplet() }}</td>
                        <td>
                            {{ $voucher->statut()->libelle() }}
                            @if ($voucher->statut() === \App\Enums\StatutVoucher::NonUtilise && $voucher->date_expiration)
                                (expire le {{ $voucher->date_expiration->format('d/m/Y') }})
                            @elseif ($voucher->statut() === \App\Enums\StatutVoucher::EnCours)
                                sur {{ $voucher->machine->nom }}, fin à {{ $voucher->date_fin->format('H:i') }}
                            @endif
                        </td>
                        <td>
                            @unless ($voucher->estDemarre())
                                <a href="{{ route('personnel.vouchers.edit', $voucher) }}">Modifier la durée</a>
                                <form method="POST" action="{{ route('personnel.vouchers.destroy', $voucher) }}" style="display:inline"
                                      onsubmit="return confirm('Annuler ce voucher ? Il sera supprimé.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Annuler</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        @if ($vouchers->hasPages())
            <p>
                @if ($vouchers->previousPageUrl()) <a href="{{ $vouchers->previousPageUrl() }}">Page précédente</a> @endif
                Page {{ $vouchers->currentPage() }} / {{ $vouchers->lastPage() }}
                @if ($vouchers->nextPageUrl()) <a href="{{ $vouchers->nextPageUrl() }}">Page suivante</a> @endif
            </p>
        @endif
    @endif
@endsection
