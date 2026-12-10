@extends('layouts.app')

@section('titre', 'Modifier un voucher')

@section('contenu')
    <h1>Voucher {{ $voucher->code }}</h1>

    <p>Client : {{ $voucher->client->nomComplet() }} – Forfait : {{ $voucher->forfait->nom }}</p>

    <form method="POST" action="{{ route('personnel.vouchers.update', $voucher) }}">
        @csrf
        @method('PUT')

        <p>
            <label for="duree_minutes">Durée (en minutes)</label>
            <input type="number" id="duree_minutes" name="duree_minutes" value="{{ old('duree_minutes', $voucher->duree_minutes) }}" min="1" max="1440" required>
            @error('duree_minutes') <span role="alert">{{ $message }}</span> @enderror
        </p>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('personnel.vouchers.index', ['client' => $voucher->client_id]) }}">Retour</a>
    </form>
@endsection
