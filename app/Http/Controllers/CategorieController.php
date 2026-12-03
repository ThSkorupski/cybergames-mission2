<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategorieRequest;
use App\Models\CategorieMachine;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Gestion des catégories de machines (ex. « PC gaming », « Console »). */
class CategorieController extends Controller
{
    public function index(): View
    {
        return view('personnel.categories.index', [
            'categories' => CategorieMachine::withCount('machines')->orderBy('libelle')->get(),
        ]);
    }

    public function create(): View
    {
        return view('personnel.categories.create', ['categorie' => new CategorieMachine]);
    }

    public function store(CategorieRequest $request): RedirectResponse
    {
        CategorieMachine::create($request->validated());

        return redirect()->route('personnel.categories.index')->with('succes', 'La catégorie a été créée.');
    }

    public function edit(CategorieMachine $categorie): View
    {
        return view('personnel.categories.edit', ['categorie' => $categorie]);
    }

    public function update(CategorieRequest $request, CategorieMachine $categorie): RedirectResponse
    {
        $categorie->update($request->validated());

        return redirect()->route('personnel.categories.index')->with('succes', 'La catégorie a été modifiée.');
    }

    /** Une catégorie encore utilisée ne peut pas être supprimée. */
    public function destroy(CategorieMachine $categorie): RedirectResponse
    {
        $liste = redirect()->route('personnel.categories.index');

        if ($categorie->machines()->exists() || $categorie->forfaits()->exists() || $categorie->vouchers()->exists()) {
            return $liste->with('erreur', 'Cette catégorie est encore utilisée par des machines, des forfaits ou des vouchers : elle ne peut pas être supprimée.');
        }

        $categorie->delete();

        return $liste->with('succes', 'La catégorie a été supprimée.');
    }
}
