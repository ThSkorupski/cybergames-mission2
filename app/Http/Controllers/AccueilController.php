<?php

namespace App\Http\Controllers;

use App\Enums\StatutVoucher;
use App\Models\Forfait;
use App\Models\Machine;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccueilController extends Controller
{
    /** Après connexion : le personnel va au tableau de bord, le client voit son espace. */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->estPersonnel()) {
            return redirect()->route('personnel.accueil');
        }

        $vouchers = $request->user()->vouchers()->with(['forfait', 'categorie', 'machine'])->latest('id')->get();
        $parStatut = $vouchers->groupBy(fn (Voucher $voucher) => $voucher->statut()->value);

        return view('accueil.client', [
            'enCours' => $parStatut->get(StatutVoucher::EnCours->value)?->first(),
            // ceux qui expirent le plus tôt en premier
            'disponibles' => $parStatut->get(StatutVoucher::NonUtilise->value, collect())->sortBy('date_expiration'),
            'passes' => $vouchers->filter(fn (Voucher $voucher) => in_array($voucher->statut(), [StatutVoucher::Termine, StatutVoucher::Expire], true)),
        ]);
    }

    public function personnel(): View
    {
        return view('personnel.accueil', [
            'nbMachines' => Machine::count(),
            'nbForfaits' => Forfait::where('actif', true)->count(),
        ]);
    }
}
