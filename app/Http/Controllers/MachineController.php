<?php

namespace App\Http\Controllers;

use App\Enums\StatutMachine;
use App\Http\Requests\MachineRequest;
use App\Models\CategorieMachine;
use App\Models\Jeu;
use App\Models\Machine;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Gestion des machines : catégorie, jeux installés, statut. */
class MachineController extends Controller
{
    public function index(): View
    {
        return view('personnel.machines.index', [
            // with() : charge catégories et jeux en une fois au lieu d'une requête par ligne
            'machines' => Machine::with(['categorie', 'jeux', 'voucherEnCours'])->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('personnel.machines.create', $this->donneesFormulaire(new Machine));
    }

    public function store(MachineRequest $request): RedirectResponse
    {
        $machine = Machine::create($request->safe()->only(['nom', 'categorie_id', 'statut']));
        $machine->jeux()->sync($request->validated('jeux', []));

        return redirect()->route('personnel.machines.index')->with('succes', 'La machine a été créée.');
    }

    public function edit(Machine $machine): View
    {
        return view('personnel.machines.edit', $this->donneesFormulaire($machine));
    }

    public function update(MachineRequest $request, Machine $machine): RedirectResponse
    {
        $machine->update($request->safe()->only(['nom', 'categorie_id', 'statut']));
        // sync() ajoute les jeux cochés et retire les autres
        $machine->jeux()->sync($request->validated('jeux', []));

        return redirect()->route('personnel.machines.index')->with('succes', 'La machine a été modifiée.');
    }

    /** Supprime la machine, ou la met hors service si elle a déjà servi (on garde l'historique). */
    public function destroy(Machine $machine): RedirectResponse
    {
        $liste = redirect()->route('personnel.machines.index');

        if ($machine->vouchers()->exists()) {
            if ($machine->statut === StatutMachine::HorsService) {
                return $liste->with('erreur', 'Cette machine a déjà servi et elle est déjà hors service : elle est conservée pour l\'historique.');
            }

            $machine->update(['statut' => StatutMachine::HorsService]);

            return $liste->with('succes', 'Cette machine a déjà servi : elle a été mise hors service au lieu d\'être supprimée.');
        }

        $machine->delete();

        return $liste->with('succes', 'La machine a été supprimée.');
    }

    /** Listes nécessaires au formulaire (création et modification). */
    private function donneesFormulaire(Machine $machine): array
    {
        return [
            'machine' => $machine,
            'categories' => CategorieMachine::orderBy('libelle')->get(),
            'statuts' => StatutMachine::cases(),
            'jeux' => Jeu::orderBy('titre')->get(),
        ];
    }
}
