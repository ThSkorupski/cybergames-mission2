<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\ClientRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Gestion des comptes clients par le personnel.
 * Ce contrôleur ne touche jamais aux comptes du personnel ni des admins (404).
 */
class ClientController extends Controller
{
    public function index(): View
    {
        return view('personnel.clients.index', [
            'clients' => User::where('role', Role::Client)->orderBy('nom')->orderBy('prenom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('personnel.clients.create', ['client' => new User]);
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        // le rôle reste « client » : il n'est pas remplissable par le formulaire
        User::create($request->safe()->only(['nom', 'prenom', 'pseudo', 'email', 'password']));

        return redirect()->route('personnel.clients.index')->with('succes', 'Le compte client a été créé.');
    }

    public function edit(User $client): View
    {
        $this->verifierClient($client);

        return view('personnel.clients.edit', ['client' => $client]);
    }

    public function update(ClientRequest $request, User $client): RedirectResponse
    {
        $this->verifierClient($client);

        $client->fill($request->safe()->only(['nom', 'prenom', 'pseudo', 'email']));
        // mot de passe laissé vide : on garde l'ancien
        if ($request->filled('password')) {
            $client->password = $request->validated('password');
        }
        $client->actif = $request->boolean('actif');
        $client->save();

        return redirect()->route('personnel.clients.index')->with('succes', 'Le compte client a été modifié.');
    }

    /** Supprime le client, ou le désactive s'il a des vouchers (on garde l'historique). */
    public function destroy(User $client): RedirectResponse
    {
        $this->verifierClient($client);
        $liste = redirect()->route('personnel.clients.index');

        if ($client->vouchers()->exists()) {
            if (! $client->actif) {
                return $liste->with('erreur', 'Ce client a des vouchers et son compte est déjà désactivé : il est conservé pour l\'historique.');
            }

            $client->actif = false;
            $client->save();

            return $liste->with('succes', 'Ce client a des vouchers : son compte a été désactivé au lieu d\'être supprimé.');
        }

        $client->delete();

        return $liste->with('succes', 'Le compte client a été supprimé.');
    }

    private function verifierClient(User $client): void
    {
        abort_if($client->estPersonnel(), 404);
    }
}
