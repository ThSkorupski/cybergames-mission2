@extends('layouts.app')

@section('titre', 'Mon espace')

@section('contenu')
    <h1>Bonjour {{ auth()->user()->prenom }}</h1>

    @if ($enCours)
        <div class="session">
            <h2>Session en cours</h2>
            <p>
                Voucher {{ $enCours->code }} sur <strong>{{ $enCours->machine->nom }}</strong>,
                fin à {{ $enCours->date_fin->format('H:i') }}.
            </p>
            {{-- le serveur donne le nombre de secondes, le JavaScript ne fait que décompter --}}
            <p>
                Temps restant :
                <strong id="compte-a-rebours" data-secondes="{{ max(0, $enCours->date_fin->getTimestamp() - now()->getTimestamp()) }}">
                    {{ $enCours->minutesRestantes() }} min
                </strong>
            </p>
        </div>
    @endif

    <h2>Mes vouchers disponibles</h2>
    @if ($disponibles->isEmpty())
        <p>Vous n'avez pas de voucher disponible. Adressez-vous au personnel du cybercafé.</p>
    @else
        <div class="tableau">
        <table>
            <thead>
                <tr><th>Code</th><th>Forfait</th><th>Durée</th><th>Machine</th><th>À utiliser avant le</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($disponibles as $voucher)
                    <tr>
                        <td>{{ $voucher->code }}</td>
                        <td>{{ $voucher->forfait->nom }}</td>
                        <td>{{ $voucher->dureeLisible() }}</td>
                        <td>{{ $voucher->categorie->libelle }}</td>
                        <td>{{ $voucher->date_expiration?->format('d/m/Y') }}</td>
                        <td>
                            @if ($enCours)
                                Disponible après la session en cours
                            @else
                                <a class="bouton" href="{{ route('vouchers.choisir', $voucher) }}">Démarrer</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif

    @if ($passes->isNotEmpty())
        <h2>Historique</h2>
        <div class="tableau">
        <table>
            <thead>
                <tr><th>Code</th><th>Forfait</th><th>Durée</th><th>Utilisé le</th><th>Statut</th></tr>
            </thead>
            <tbody>
                @foreach ($passes as $voucher)
                    <tr>
                        <td>{{ $voucher->code }}</td>
                        <td>{{ $voucher->forfait->nom }}</td>
                        <td>{{ $voucher->dureeLisible() }}</td>
                        <td>{{ $voucher->date_debut?->format('d/m/Y H:i') ?? '–' }}</td>
                        <td>{{ $voucher->statut()->libelle() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif

    @if ($enCours)
        <script>
            const zone = document.getElementById('compte-a-rebours');
            const fin = Date.now() + Number(zone.dataset.secondes) * 1000;
            const deux = (n) => String(n).padStart(2, '0');

            function afficher() {
                const reste = Math.max(0, Math.round((fin - Date.now()) / 1000));
                zone.textContent = `${Math.floor(reste / 3600)} h ${deux(Math.floor(reste / 60) % 60)} min ${deux(reste % 60)} s`;

                if (reste === 0) {
                    clearInterval(minuteur);
                    // la page recharge pour afficher le voucher comme terminé
                    setTimeout(() => location.reload(), 1500);
                }
            }

            const minuteur = setInterval(afficher, 1000);
            afficher();
        </script>
    @endif
@endsection
