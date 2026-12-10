@extends('layouts.app')

@section('titre', 'Choisir une machine')

@section('contenu')
    <h1>Choisir une machine</h1>

    <p>Voucher {{ $voucher->code }} : {{ $voucher->forfait->nom }}, {{ $voucher->dureeLisible() }} sur {{ $voucher->categorie->libelle }}.</p>

    @if ($machines->isEmpty())
        <p>Aucune machine libre dans cette catégorie pour le moment. Réessayez un peu plus tard.</p>
    @else
        <form method="POST" action="{{ route('vouchers.demarrer', $voucher) }}"
              onsubmit="return confirm('Démarrer maintenant ? Le temps ne peut pas être mis en pause.');">
            @csrf

            @foreach ($machines as $machine)
                <p>
                    <label>
                        <input type="radio" name="machine_id" value="{{ $machine->id }}" required>
                        <strong>{{ $machine->nom }}</strong>
                        @if ($machine->jeux->isNotEmpty())
                            – {{ $machine->jeux->pluck('titre')->implode(', ') }}
                        @endif
                    </label>
                </p>
            @endforeach
            @error('machine_id') <p role="alert">{{ $message }}</p> @enderror

            <button type="submit">Démarrer</button>
        </form>
    @endif

    <p><a href="{{ route('accueil') }}">Retour</a></p>
@endsection
