<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForfaitRequest;
use App\Models\CategorieMachine;
use App\Models\Forfait;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Gestion des forfaits jeu : temps d'accès prédéfini sur une catégorie de machine. */
class ForfaitController extends Controller
{
    public function index(): View
    {
        return view('personnel.forfaits.index', [
            // les forfaits actifs d'abord, les archivés à la fin
            'forfaits' => Forfait::with('categorie')->orderByDesc('actif')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('personnel.forfaits.create', $this->donneesFormulaire(new Forfait));
    }

    public function store(ForfaitRequest $request): RedirectResponse
    {
        Forfait::create($request->safe()->only(['nom', 'duree_minutes', 'prix', 'categorie_id']));

        return redirect()->route('personnel.forfaits.index')->with('succes', 'Le forfait a été créé.');
    }

    public function edit(Forfait $forfait): View
    {
        return view('personnel.forfaits.edit', $this->donneesFormulaire($forfait));
    }

    /** Les vouchers déjà donnés gardent leur durée et leur catégorie (elles y sont recopiées). */
    public function update(ForfaitRequest $request, Forfait $forfait): RedirectResponse
    {
        $forfait->fill($request->safe()->only(['nom', 'duree_minutes', 'prix', 'categorie_id']));
        $forfait->actif = $request->boolean('actif');
        $forfait->save();

        return redirect()->route('personnel.forfaits.index')->with('succes', 'Le forfait a été modifié.');
    }

    /** Supprime le forfait, ou l'archive s'il a déjà servi à créer des vouchers. */
    public function destroy(Forfait $forfait): RedirectResponse
    {
        $liste = redirect()->route('personnel.forfaits.index');

        if ($forfait->vouchers()->exists()) {
            if (! $forfait->actif) {
                return $liste->with('erreur', 'Ce forfait a des vouchers et il est déjà archivé : il est conservé pour l\'historique.');
            }

            $forfait->update(['actif' => false]);

            return $liste->with('succes', 'Ce forfait a des vouchers : il a été archivé au lieu d\'être supprimé.');
        }

        $forfait->delete();

        return $liste->with('succes', 'Le forfait a été supprimé.');
    }

    private function donneesFormulaire(Forfait $forfait): array
    {
        return [
            'forfait' => $forfait,
            'categories' => CategorieMachine::orderBy('libelle')->get(),
        ];
    }
}
