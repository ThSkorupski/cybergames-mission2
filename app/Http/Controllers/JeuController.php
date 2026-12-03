<?php

namespace App\Http\Controllers;

use App\Http\Requests\JeuRequest;
use App\Models\Jeu;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Catalogue des jeux installables sur les machines. */
class JeuController extends Controller
{
    public function index(): View
    {
        return view('personnel.jeux.index', [
            'jeux' => Jeu::withCount('machines')->orderBy('titre')->get(),
        ]);
    }

    public function create(): View
    {
        return view('personnel.jeux.create', ['jeu' => new Jeu]);
    }

    public function store(JeuRequest $request): RedirectResponse
    {
        Jeu::create($request->validated());

        return redirect()->route('personnel.jeux.index')->with('succes', 'Le jeu a été ajouté.');
    }

    public function edit(Jeu $jeu): View
    {
        return view('personnel.jeux.edit', ['jeu' => $jeu]);
    }

    public function update(JeuRequest $request, Jeu $jeu): RedirectResponse
    {
        $jeu->update($request->validated());

        return redirect()->route('personnel.jeux.index')->with('succes', 'Le jeu a été modifié.');
    }

    /** La base retire automatiquement le jeu des machines (cascadeOnDelete). */
    public function destroy(Jeu $jeu): RedirectResponse
    {
        $jeu->delete();

        return redirect()->route('personnel.jeux.index')->with('succes', 'Le jeu a été supprimé.');
    }
}
