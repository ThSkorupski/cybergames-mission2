<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\AttributionRequest;
use App\Models\Forfait;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Attribution des vouchers aux clients par le personnel. */
class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        // « ?client=3 » dans l'adresse : n'affiche que les vouchers de ce client
        $client = $request->integer('client')
            ? User::where('role', Role::Client)->findOrFail($request->integer('client'))
            : null;

        return view('personnel.vouchers.index', [
            'client' => $client,
            'vouchers' => Voucher::with(['client', 'forfait', 'categorie', 'machine', 'attribuePar'])
                ->when($client, fn ($requete) => $requete->where('client_id', $client->id))
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('personnel.vouchers.create', [
            // seuls les comptes et forfaits actifs sont proposés
            'clients' => User::where('role', Role::Client)->where('actif', true)->orderBy('nom')->orderBy('prenom')->get(),
            'forfaits' => Forfait::with('categorie')->where('actif', true)->orderBy('nom')->get(),
            'clientChoisi' => $request->integer('client'),
        ]);
    }

    public function store(AttributionRequest $request): RedirectResponse
    {
        $client = User::findOrFail($request->validated('client_id'));
        $forfait = Forfait::findOrFail($request->validated('forfait_id'));
        $quantite = (int) $request->validated('quantite');

        // transaction : soit tous les vouchers sont créés, soit aucun
        DB::transaction(function () use ($client, $forfait, $quantite, $request) {
            for ($i = 0; $i < $quantite; $i++) {
                Voucher::attribuer($client, $forfait, $request->user());
            }
        });

        return redirect()
            ->route('personnel.vouchers.index', ['client' => $client->id])
            ->with('succes', $quantite.' voucher(s) attribué(s) à '.$client->nomComplet().'.');
    }

    public function edit(Voucher $voucher): View|RedirectResponse
    {
        if ($voucher->estDemarre()) {
            return $this->refusDemarre();
        }

        return view('personnel.vouchers.edit', ['voucher' => $voucher->load(['client', 'forfait'])]);
    }

    /** Correction de la durée, seulement tant que le voucher n'a pas démarré. */
    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $donnees = $request->validate([
            'duree_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        return $this->siNonDemarre($voucher, function (Voucher $voucher) use ($donnees) {
            $voucher->modifierDuree((int) $donnees['duree_minutes']);

            return 'La durée du voucher '.$voucher->code.' a été modifiée.';
        });
    }

    /** Annulation d'un voucher attribué par erreur. */
    public function destroy(Voucher $voucher): RedirectResponse
    {
        return $this->siNonDemarre($voucher, function (Voucher $voucher) {
            $voucher->delete();

            return 'Le voucher '.$voucher->code.' a été annulé.';
        });
    }

    /**
     * Exécute l'action en verrouillant la ligne, pour que le voucher ne puisse pas
     * être démarré entre la vérification et la modification.
     */
    private function siNonDemarre(Voucher $voucher, callable $action): RedirectResponse
    {
        return DB::transaction(function () use ($voucher, $action) {
            $voucher = Voucher::lockForUpdate()->findOrFail($voucher->id);

            if ($voucher->estDemarre()) {
                return $this->refusDemarre();
            }

            $message = $action($voucher);

            return redirect()
                ->route('personnel.vouchers.index', ['client' => $voucher->client_id])
                ->with('succes', $message);
        });
    }

    private function refusDemarre(): RedirectResponse
    {
        return redirect()->route('personnel.vouchers.index')
            ->with('erreur', 'Ce voucher a déjà été démarré : il ne peut plus être modifié ni annulé.');
    }
}
