<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Voucher;
use App\Services\DemarrageVoucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use LogicException;

/** Actions d'un client sur SES vouchers. */
class EspaceClientController extends Controller
{
    /** Liste des machines libres de la catégorie du voucher. */
    public function choisirMachine(Request $request, Voucher $voucher): View|RedirectResponse
    {
        $this->verifierProprietaire($request, $voucher);

        if ($voucher->estDemarre() || $voucher->estExpire()) {
            return redirect()->route('accueil')->with('erreur', 'Ce voucher ne peut plus être démarré.');
        }

        return view('client.choisir-machine', [
            'voucher' => $voucher->load(['categorie', 'forfait']),
            'machines' => Machine::libre()->with('jeux')->where('categorie_id', $voucher->categorie_id)->orderBy('nom')->get(),
        ]);
    }

    public function demarrer(Request $request, Voucher $voucher, DemarrageVoucher $demarrage): RedirectResponse
    {
        $this->verifierProprietaire($request, $voucher);

        $donnees = $request->validate(
            ['machine_id' => ['required', 'integer', 'exists:machines,id']],
            ['machine_id.required' => 'Choisissez une machine.'],
        );

        try {
            $voucher = $demarrage->demarrer($request->user(), $voucher->id, (int) $donnees['machine_id']);
        } catch (LogicException $e) {
            return redirect()->route('accueil')->with('erreur', $e->getMessage());
        }

        return redirect()->route('accueil')->with(
            'succes',
            'C\'est parti sur '.$voucher->machine->nom.' jusqu\'à '.$voucher->date_fin->format('H:i').'.',
        );
    }

    /** Le voucher d'un autre client est traité comme inexistant. */
    private function verifierProprietaire(Request $request, Voucher $voucher): void
    {
        abort_unless($voucher->client_id === $request->user()->id, 404);
    }
}
