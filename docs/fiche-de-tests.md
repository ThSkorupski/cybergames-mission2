# Fiche de tests – CyberGames, Mission 2

10 décembre 2026

## Conditions

Les 47 scénarios ci-dessous ont été rejoués le 10 décembre 2026 par un script qui envoie les requêtes au site local, sur une base temporaire remplie par le seeder. La colonne « Résultat obtenu » reprend le message ou l'état réellement observé. Résultat : 47 réussis sur 47.

Ce script ne remplace pas un essai à l'écran : l'affichage, le compte à rebours et les fenêtres de confirmation sont à vérifier à la main (dernier tableau).

## Connexion et droits

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| C1 | Un client se connecte | Il arrive sur son espace | Page / avec « Mes vouchers disponibles » | Réussi |
| C2 | Un membre du personnel se connecte | Il arrive sur le tableau de bord | Redirection vers /personnel | Réussi |
| C3 | Mauvais mot de passe | Refus avec un message | Adresse e-mail ou mot de passe incorrect. | Réussi |
| C4 | Compte désactivé | Connexion refusée | Ce compte est désactivé. Contactez le personnel du cybercafé. | Réussi |
| C5 | 6 essais ratés de suite | Connexion bloquée un moment | Trop de tentatives. Réessayez dans 52 secondes. | Réussi |
| C6 | Visiteur non connecté sur /personnel | Renvoi vers la connexion | Redirection vers /login | Réussi |
| C7 | Un client tape l'adresse /personnel/clients | Accès interdit | Erreur 403 | Réussi |
| C8 | Formulaire envoyé sans jeton CSRF | Requête rejetée | Erreur 419 | Réussi |

## Comptes clients

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| K1 | Créer un client | Compte créé avec le rôle client | Le compte client a été créé. | Réussi |
| K2 | Créer un client avec un e-mail déjà pris | Refus | Cette valeur est déjà utilisée pour le champ adresse e-mail. | Réussi |
| K3 | Mot de passe trop court | Refus | Le champ mot de passe doit contenir au moins 8 caractères. | Réussi |
| K4 | Modifier un client sans changer son mot de passe | Modification enregistrée | Le compte client a été modifié. | Réussi |
| K5 | Supprimer un client sans voucher | Compte supprimé | Le compte client a été supprimé. | Réussi |
| K6 | Modifier un compte du personnel par l'écran des clients | Introuvable | Erreur 404 | Réussi |

## Machines, catégories, jeux

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| M1 | Créer une machine avec une catégorie et 2 jeux | Machine créée avec ses jeux | La machine a été créée. | Réussi |
| M2 | Créer une machine avec un nom déjà pris | Refus | Cette valeur est déjà utilisée pour le champ nom. | Réussi |
| M3 | Supprimer une machine jamais utilisée | Machine supprimée | La machine a été supprimée. | Réussi |
| M4 | Supprimer une catégorie encore utilisée | Refus avec un message clair | Cette catégorie est encore utilisée par des machines, des forfaits ou des vouchers : elle ne peut pas être supprimée. | Réussi |
| M5 | Ajouter puis supprimer un jeu | Jeu ajouté puis retiré | Le jeu a été supprimé. | Réussi |

## Forfaits

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| F1 | Créer un forfait de 90 minutes | Forfait créé | Le forfait a été créé. | Réussi |
| F2 | Durée de 0 minute | Refus | Le champ durée doit être au moins égal à 1. | Réussi |
| F3 | Prix avec 3 chiffres après la virgule | Refus | Le prix ne doit pas avoir plus de 2 chiffres après la virgule. | Réussi |
| F4 | Supprimer un forfait sans voucher | Forfait supprimé | Le forfait a été supprimé. | Réussi |

## Attribution des vouchers

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| V1 | Attribuer 3 vouchers à un client | 3 vouchers créés | 3 voucher(s) attribué(s) à Chloé Lefebvre. | Réussi |
| V2 | Attribuer 11 vouchers d'un coup | Refus (10 maximum) | Le champ quantité ne doit pas dépasser 10. | Réussi |
| V3 | Attribuer à un compte désactivé (formulaire falsifié) | Refus | Choisissez un client avec un compte actif. | Réussi |
| V4 | Corriger la durée d'un voucher non démarré | Durée modifiée | La durée du voucher CG-ZUPP-FQTV a été modifiée. | Réussi |
| V5 | Annuler un voucher non démarré | Voucher supprimé | Le voucher CG-ZUPP-FQTV a été annulé. | Réussi |
| V6 | Modifier un forfait déjà attribué | Les vouchers déjà donnés gardent leur durée | Forfait passé à 45 min, voucher resté à 60 min | Réussi |

## Espace client

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| E1 | Le client consulte son espace | Il voit ses vouchers disponibles | 2 vouchers avec un lien « Démarrer » | Réussi |
| E2 | Choisir une machine pour un voucher « PC gaming » | Seules les machines libres de la catégorie | GAMING-01, GAMING-02 | Réussi |
| E3 | Un client vise le voucher d'un autre | Introuvable | Erreur 404 à l'affichage, 404 au démarrage | Réussi |
| E4 | Démarrer un voucher expiré | Refus | Ce voucher a expiré. | Réussi |
| E5 | Machine d'une autre catégorie (formulaire falsifié) | Refus | Cette machine n'est pas de la catégorie prévue par le voucher. | Réussi |
| E6 | Machine en maintenance | Refus | Cette machine n'est pas disponible. | Réussi |
| E7 | Démarrer un voucher de 1 h sur une machine libre | Session lancée, temps restant affiché | C'est parti sur GAMING-01 jusqu'à 11:24. Compte à rebours initialisé à 3600 s. | Réussi |
| E8 | Démarrer un 2e voucher pendant une session | Refus | Vous avez déjà un voucher en cours. | Réussi |
| E9 | Un autre client vise la machine occupée | Refus | Cette machine vient d'être prise. Choisissez-en une autre. | Réussi |
| E10 | Le personnel consulte les machines | La machine est indiquée occupée | Occupée jusqu'à 11:24 | Réussi |
| E11 | Le personnel annule un voucher démarré | Refus | Ce voucher a déjà été démarré : il ne peut plus être modifié ni annulé. | Réussi |
| E12 | La durée de la session est écoulée | Voucher « Terminé », machine de nouveau libre | Voucher dans l'historique, GAMING-01 de nouveau proposée | Réussi |

## Conservation de l'historique

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| H1 | Supprimer un client qui a des vouchers | Compte désactivé, pas effacé | Ce client a des vouchers : son compte a été désactivé au lieu d'être supprimé. | Réussi |
| H2 | Ce client était encore connecté | Il est déconnecté | Redirection vers /login | Réussi |
| H3 | Supprimer un forfait qui a des vouchers | Forfait archivé | Ce forfait a des vouchers : il a été archivé au lieu d'être supprimé. | Réussi |
| H4 | Supprimer une machine qui a déjà servi | Mise hors service | Cette machine a déjà servi : elle a été mise hors service au lieu d'être supprimée. | Réussi |

## Démarrages simultanés

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| S1 | Deux clients démarrent au même instant sur la même machine | Un seul réussit | démarré / refusé : Cette machine vient d'être prise. Choisissez-en une autre. | Réussi |
| S2 | Un client démarre deux vouchers au même instant | Un seul réussit | démarré / refusé : Vous avez déjà un voucher en cours. | Réussi |

## À vérifier à la main dans un navigateur

| Réf. | Scénario | Résultat attendu | Résultat obtenu | État |
| --- | --- | --- | --- | --- |
| N1 | Regarder le compte à rebours d'une session | Il diminue chaque seconde |  | À faire |
| N2 | Laisser une session courte (1 min) se terminer | La page se recharge et le voucher passe dans l'historique |  | À faire |
| N3 | Cliquer sur « Démarrer » puis « Annuler » dans la confirmation | Rien n'est démarré |  | À faire |
| N4 | Cliquer sur un bouton de suppression puis « Annuler » | Rien n'est supprimé |  | À faire |
