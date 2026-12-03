<?php

namespace App\Http\Controllers;

use App\Models\Forfait;
use App\Models\Machine;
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

        return view('accueil.client');
    }

    public function personnel(): View
    {
        return view('personnel.accueil', [
            'nbMachines' => Machine::count(),
            'nbForfaits' => Forfait::where('actif', true)->count(),
        ]);
    }
}
