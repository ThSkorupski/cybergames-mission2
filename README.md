# CyberGames – gestion du cybercafé

Application web de gestion du cybercafé CyberGames Arras (BTS SIO SLAM, Mission 2), développée avec Laravel 13 et MySQL.

- **Personnel :** comptes clients, machines (catégorie, jeux, disponibilité), forfaits, attribution de vouchers.
- **Client :** consultation de ses vouchers, démarrage sur une machine libre, temps restant.

## Documentation

| Document | Contenu |
| --- | --- |
| [Cahier des charges](docs/cahier-des-charges.md) | Besoins, règles de gestion, sécurité, limites |
| [Schéma de la base](docs/schema-bdd.md) | Tables, relations, choix de modélisation |
| [Schéma du site](docs/schema-site.md) | Parcours, adresses, contrôles d'accès |
| [Fiche de tests](docs/fiche-de-tests.md) | Scénarios et résultats |
| [Export de la base](database/cybergames_mission2.sql) | Structure et données de démonstration |

## Installation en local

Prérequis : PHP 8.3 (extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `intl`), Composer 2, MySQL.

1. Récupérer le projet et ses dépendances :
   ```
   git clone https://github.com/ThSkorupski/cybergames-mission2.git
   cd cybergames-mission2
   composer install
   ```
2. Copier `.env.example` en `.env`, puis renseigner `DB_USERNAME` et `DB_PASSWORD`.
3. Générer la clé de l'application : `php artisan key:generate`
4. Créer la base MySQL vide `cybergames_mission2_laravel` (interclassement `utf8mb4_unicode_ci`).
5. Remplir la base, au choix :
   - **avec les migrations (conseillé)** : `php artisan migrate --seed`
   - **avec l'export SQL** : importer `database/cybergames_mission2.sql` dans la base (phpMyAdmin, onglet « Importer »). L'import remplace les tables de même nom.
6. Lancer le serveur : `php -S 127.0.0.1:8000 -t public`
7. Ouvrir http://127.0.0.1:8000

### Avec UniServer Zero

Démarrer MySQL dans le panneau UniServer, et indiquer le fichier de configuration PHP à l'étape 6, sinon le pilote MySQL n'est pas chargé (« could not find driver ») :

```
php -c chemin\vers\UniServerZ\core\php83\php-cli.ini -S 127.0.0.1:8000 -t public
```

### Pour une démonstration

Mettre `APP_DEBUG=false` dans `.env` pour ne pas afficher de détails techniques en cas d'erreur.

## Comptes de démonstration

Mot de passe commun : `motdepasse123`. Ces comptes sont fictifs et le seeder refuse de les créer en production.

| E-mail | Rôle |
| --- | --- |
| `admin@cybergames.test` | Administrateur |
| `personnel@cybergames.test` | Personnel |
| `client@cybergames.test` | Client |
| `client2@cybergames.test` | Client |
| `ancien@cybergames.test` | Client désactivé (connexion refusée) |

L'export SQL contient en plus quelques vouchers d'exemple. Un voucher non utilisé expire 30 jours après son attribution : passé ce délai, en attribuer un nouveau avec le compte du personnel.

## Organisation du code

| Dossier | Contenu |
| --- | --- |
| `routes/web.php` | Adresses du site et contrôles d'accès |
| `app/Http/Controllers/` | Un contrôleur par rubrique |
| `app/Http/Requests/` | Validation des formulaires |
| `app/Http/Middleware/` | Compte actif, pages réservées au personnel |
| `app/Models/` | Modèles Eloquent et règles des vouchers |
| `app/Services/DemarrageVoucher.php` | Démarrage d'un voucher, protégé contre les demandes simultanées |
| `app/Enums/` | Rôles et statuts |
| `resources/views/` | Pages Blade |
| `public/css/style.css` | Mise en forme du site |
| `database/` | Migrations, données de test, export SQL |
| `lang/fr/` | Messages de validation en français |

## Tests automatisés

```
php artisan test
```
