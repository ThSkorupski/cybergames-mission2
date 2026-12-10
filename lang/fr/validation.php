<?php

// Messages de validation en français (utilisés quand APP_LOCALE=fr).
return [
    'boolean' => 'Le champ :attribute doit être vrai ou faux.',
    'decimal' => 'Le champ :attribute doit avoir :decimal décimales.',
    'email' => 'L\'adresse e-mail n\'est pas valide.',
    'enum' => 'La valeur choisie pour :attribute n\'est pas valide.',
    'exists' => 'La valeur choisie pour :attribute n\'existe pas.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'array' => 'Le champ :attribute n\'est pas valide.',
    'max' => [
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'min' => [
        'numeric' => 'Le champ :attribute doit être au moins égal à :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'unique' => 'Cette valeur est déjà utilisée pour le champ :attribute.',

    'attributes' => [
        'nom' => 'nom',
        'prenom' => 'prénom',
        'pseudo' => 'pseudo',
        'email' => 'adresse e-mail',
        'password' => 'mot de passe',
        'actif' => 'compte actif',
        'categorie_id' => 'catégorie',
        'duree_minutes' => 'durée',
        'prix' => 'prix',
        'client_id' => 'client',
        'forfait_id' => 'forfait',
        'quantite' => 'quantité',
        'statut' => 'statut',
        'jeux' => 'jeux',
        'jeux.*' => 'jeux',
        'libelle' => 'libellé',
        'description' => 'description',
        'titre' => 'titre',
        'editeur' => 'éditeur',
    ],
];
