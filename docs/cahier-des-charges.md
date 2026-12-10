# Cahier des charges – CyberGames, Mission 2

10 décembre 2026

## Contexte et objectif

La Mission 2 livre une application web de gestion du cybercafé de CyberGames Arras, hébergée en local.

Fondée en 1998 à Arras, CyberGames propose des sessions de jeu en réseau dans son cybercafé et organise des tournois e-sport. L'application permet au personnel de gérer les clients, les machines, les forfaits et les vouchers, et aux clients d'utiliser leurs vouchers.

## Périmètre

| Inclus | Hors périmètre de la Mission 2 |
| --- | --- |
| Connexion et déconnexion | Tournois (traités par la Mission 1) |
| Comptes clients | Gestion des comptes du personnel |
| Machines, catégories et jeux | Paiement et facturation |
| Forfaits et vouchers | Réservation d'une machine à l'avance |
| Espace client avec démarrage d'un voucher | Pilotage du poste (verrouillage à la fin du temps) |
| Hébergement local | Déploiement sur serveur, HTTPS et supervision |

## Acteurs et droits

Les droits sont vérifiés côté serveur à chaque requête.

| Profil | Valeur de `role` | Droits |
| --- | --- | --- |
| Visiteur | Aucune (non connecté) | Se connecter |
| Client | `client` | Consulter ses vouchers, démarrer un voucher, se déconnecter |
| Personnel | `personnel` | Gérer les clients, machines, catégories, jeux, forfaits et vouchers |
| Administrateur | `admin` | Mêmes droits que le personnel dans cette version |

Les clients ne s'inscrivent pas eux-mêmes : le personnel crée leur compte.

## Besoins fonctionnels réalisés

| Réf. | Fonction | Profil | Réalisation |
| --- | --- | --- | --- |
| F1 | Se connecter et se déconnecter | Tous | E-mail et mot de passe, page d'accueil selon le rôle |
| F2 | Créer, modifier et supprimer un compte client | Personnel | Nom, prénom, pseudo, e-mail, mot de passe, compte actif |
| F3 | Gérer les machines | Personnel | Nom, catégorie, jeux installés, statut |
| F4 | Gérer les catégories et les jeux | Personnel | Listes et formulaires dédiés |
| F5 | Créer, modifier et supprimer un forfait | Personnel | Nom, durée, prix, catégorie de machine |
| F6 | Attribuer des vouchers à un client | Personnel | 1 à 10 vouchers d'un même forfait à la fois |
| F7 | Suivre, corriger et annuler les vouchers | Personnel | Liste avec statut, filtre par client |
| F8 | Consulter ses vouchers | Client | Session en cours, vouchers disponibles, historique |
| F9 | Démarrer un voucher | Client | Choix parmi les machines libres de la bonne catégorie |
| F10 | Suivre le temps restant | Client | Heure de fin et compte à rebours |

## Règles de gestion

La fiche de la mission ne fixe pas ces valeurs : ce sont des choix de réalisation, tous contrôlés côté serveur.

| Sujet | Règle |
| --- | --- |
| Compte | E-mail unique. Pseudo facultatif, unique, 3 à 50 caractères. Mot de passe de 8 à 72 caractères. |
| Machine | Nom unique. Statut : disponible, en maintenance ou hors service. |
| Forfait | Durée de 1 à 1440 minutes. Prix de 0 à 9999,99 €. |
| Attribution | À un client actif, avec un forfait actif. Le voucher recopie la durée et la catégorie du forfait. |
| Expiration | Un voucher non utilisé expire 30 jours après son attribution. |
| Démarrage | Fait par le client, sur une machine libre et disponible de la catégorie prévue. |
| Durée | Pas de pause : un voucher de 1 h démarré à 14 h se termine à 15 h. |
| Unicité | Une seule session en cours par machine et par client. |
| Correction | La durée d'un voucher ne se modifie, et il ne s'annule, que tant qu'il n'a pas démarré. |
| Historique | Un client, un forfait ou une machine lié à des vouchers est désactivé, archivé ou mis hors service au lieu d'être supprimé. |
| Catégorie | Une catégorie encore utilisée ne peut pas être supprimée. |

## Données

La base contient sept tables métier, détaillées dans le [schéma de la base](schema-bdd.md).

| Table | Rôle |
| --- | --- |
| `users` | Comptes des clients, du personnel et des administrateurs |
| `categories_machines` | Types de machines |
| `machines` | Postes et consoles du cybercafé |
| `jeux` | Catalogue des jeux |
| `jeu_machine` | Jeux installés sur chaque machine |
| `forfaits` | Offres de temps de jeu |
| `vouchers` | Temps de jeu attribués aux clients et leur utilisation |

## Contraintes techniques et sécurité

| Élément | Choix |
| --- | --- |
| Framework | Laravel 13 (Eloquent, Blade, migrations) |
| Langage | PHP 8.3 |
| Données | MySQL |
| Interface | HTML généré par Blade, JavaScript pour le compte à rebours et les confirmations (autorisé par les enseignants) |
| Versions | Git et GitHub, une branche par fonctionnalité puis pull request |

| Risque | Mesure |
| --- | --- |
| Vol de mots de passe | Mots de passe hachés par Laravel |
| Accès non autorisé | Contrôles `auth`, `actif` et `personnel` côté serveur ; un client n'accède qu'à ses vouchers |
| Injection SQL | Requêtes préparées par Eloquent |
| XSS | Échappement automatique de Blade |
| Requêtes forgées (CSRF) | Jeton vérifié sur les formulaires, déconnexion en POST |
| Fixation de session | Identifiant renouvelé à la connexion |
| Essais répétés de mots de passe | Blocage temporaire après 5 échecs pour un même e-mail et une même adresse IP |
| Champs ajoutés à un formulaire | Seuls les champs prévus sont enregistrés, le rôle n'est jamais remplissable |
| Deux démarrages simultanés | Transaction avec verrouillage des lignes |
| Identifiants publiés | Fichier `.env` exclu du dépôt |

## Données personnelles

L'application enregistre le nom, le prénom, le pseudo, l'adresse e-mail et l'historique d'utilisation des vouchers. La table technique des sessions contient aussi l'adresse IP et le navigateur. L'export SQL du dépôt ne contient que des comptes fictifs.

## Livrables

Les livrables sont disponibles dans le [dépôt GitHub du projet](https://github.com/ThSkorupski/cybergames-mission2).

| Livrable | Emplacement |
| --- | --- |
| Code source | `app/`, `resources/views/`, `routes/`, `database/` |
| Extraction de la base | `database/cybergames_mission2.sql` |
| Schéma de la base | `docs/schema-bdd.md` |
| Schéma du site | `docs/schema-site.md` |
| Cahier des charges | `docs/cahier-des-charges.md` |
| Fiche de tests | `docs/fiche-de-tests.md` |
| Installation | `README.md` |

## Limites connues

- **Mise en forme :** l'interface n'a pas encore de feuille de style.
- **Fin de session :** le site affiche la fin du temps mais n'agit pas sur le poste.
- **Maintenance pendant une session :** le personnel peut changer le statut d'une machine occupée ; la session continue et la liste affiche « Occupée » jusqu'à sa fin.
- **Mot de passe :** le client ne peut ni le changer ni le récupérer lui-même.
- **Rôles :** l'administrateur n'a pas d'écran réservé et les comptes du personnel sont créés par le seeder.
- **Fin de contrat d'un client :** le compte est désactivé, sans anonymisation.
- **Tests automatisés :** le dépôt n'en contient que quelques-uns (accès et page de connexion).
