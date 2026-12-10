@extends('layouts.app')

@section('titre', 'Attribuer des vouchers')

@section('contenu')
    <h1>Attribuer des vouchers</h1>

    <form method="POST" action="{{ route('personnel.vouchers.store') }}">
        @csrf

        <p>
            <label for="client_id">Client</label>
            <select id="client_id" name="client_id" required>
                <option value="">Choisir un client</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id', $clientChoisi) == $client->id)>
                        {{ $client->nom }} {{ $client->prenom }} ({{ $client->email }})
                    </option>
                @endforeach
            </select>
            @error('client_id') <span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="forfait_id">Forfait</label>
            <select id="forfait_id" name="forfait_id" required>
                <option value="">Choisir un forfait</option>
                @foreach ($forfaits as $forfait)
                    <option value="{{ $forfait->id }}" @selected(old('forfait_id') == $forfait->id)>
                        {{ $forfait->nom }} – {{ $forfait->dureeLisible() }} – {{ $forfait->categorie->libelle }} – {{ number_format((float) $forfait->prix, 2, ',', ' ') }} €
                    </option>
                @endforeach
            </select>
            @error('forfait_id') <span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="quantite">Quantité</label>
            <input type="number" id="quantite" name="quantite" value="{{ old('quantite', 1) }}" min="1" max="{{ \App\Http\Requests\AttributionRequest::QUANTITE_MAX }}" required>
            @error('quantite') <span role="alert">{{ $message }}</span> @enderror
        </p>

        <p>Un voucher non utilisé expire au bout de {{ \App\Models\Voucher::JOURS_VALIDITE }} jours.</p>

        <button type="submit">Attribuer</button>
        <a href="{{ route('personnel.vouchers.index') }}">Annuler</a>
    </form>
@endsection
