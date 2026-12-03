<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\StatutMachine;
use App\Models\CategorieMachine;
use App\Models\Forfait;
use App\Models\Jeu;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Données de test : « php artisan migrate:fresh --seed » (efface toutes les tables avant).
 * Mot de passe commun aux comptes : motdepasse123
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ces comptes ont un mot de passe connu : jamais en production
        if (app()->isProduction()) {
            throw new RuntimeException('Les données de test sont interdites en production.');
        }

        // --- Comptes ---
        foreach ([
            ['admin@cybergames.test', 'Durand', 'Alice', 'alice_admin', Role::Admin, true],
            ['personnel@cybergames.test', 'Martin', 'Bruno', 'bruno_accueil', Role::Personnel, true],
            ['client@cybergames.test', 'Lefebvre', 'Chloé', 'chloe_gameuse', Role::Client, true],
            ['client2@cybergames.test', 'Petit', 'David', 'david_fps', Role::Client, true],
            // compte désactivé : sert à tester le refus de connexion
            ['ancien@cybergames.test', 'Moreau', 'Emma', 'emma_old', Role::Client, false],
        ] as [$email, $nom, $prenom, $pseudo, $role, $actif]) {
            User::forceCreate([
                'email' => $email,
                'nom' => $nom,
                'prenom' => $prenom,
                'pseudo' => $pseudo,
                'password' => 'motdepasse123', // haché automatiquement par le modèle
                'role' => $role,
                'actif' => $actif,
            ]);
        }

        // --- Catégories ---
        $gaming = CategorieMachine::create(['libelle' => 'PC gaming', 'description' => 'PC haute performance pour les jeux récents.']);
        $standard = CategorieMachine::create(['libelle' => 'PC standard', 'description' => 'PC polyvalent pour les jeux légers et la bureautique.']);
        $console = CategorieMachine::create(['libelle' => 'Console', 'description' => 'Consoles de salon avec manettes.']);

        // --- Jeux ---
        $jeux = [];
        foreach ([
            ['Counter-Strike 2', 'Valve'],
            ['League of Legends', 'Riot Games'],
            ['Rocket League', 'Psyonix'],
            ['Minecraft', 'Mojang'],
            ['FC 26', 'EA Sports'],
        ] as [$titre, $editeur]) {
            $jeux[$titre] = Jeu::create(['titre' => $titre, 'editeur' => $editeur]);
        }

        // --- Machines ---
        foreach ([
            ['GAMING-01', $gaming, StatutMachine::Disponible, ['Counter-Strike 2', 'League of Legends', 'Rocket League']],
            ['GAMING-02', $gaming, StatutMachine::Disponible, ['Counter-Strike 2', 'Rocket League']],
            ['GAMING-03', $gaming, StatutMachine::Maintenance, ['Counter-Strike 2']],
            ['STD-01', $standard, StatutMachine::Disponible, ['League of Legends', 'Minecraft']],
            ['STD-02', $standard, StatutMachine::Disponible, ['Minecraft']],
            ['CONSOLE-01', $console, StatutMachine::Disponible, ['FC 26', 'Rocket League']],
            ['CONSOLE-02', $console, StatutMachine::HorsService, ['FC 26']],
        ] as [$nom, $categorie, $statut, $titres]) {
            $machine = Machine::create(['nom' => $nom, 'categorie_id' => $categorie->id, 'statut' => $statut]);
            $machine->jeux()->attach(array_map(fn (string $titre) => $jeux[$titre]->id, $titres));
        }

        // --- Forfaits ---
        foreach ([
            ['Gaming 1 heure', 60, '5.00', $gaming],
            ['Gaming 3 heures', 180, '12.00', $gaming],
            ['Standard 1 heure', 60, '3.00', $standard],
            ['Console 2 heures', 120, '8.00', $console],
        ] as [$nom, $duree, $prix, $categorie]) {
            Forfait::create(['nom' => $nom, 'duree_minutes' => $duree, 'prix' => $prix, 'categorie_id' => $categorie->id]);
        }
    }
}
