# CyberGames – gestion du cybercafé

Application web de gestion du cybercafé (BTS SIO SLAM), développée avec Laravel 13 et MySQL.

## Installation en local

Prérequis : PHP 8.3 (extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`), Composer 2, MySQL.

1. `composer install`
2. Copier `.env.example` en `.env`, puis renseigner la connexion MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3. Créer la base de données.
4. `php artisan key:generate`
5. `php artisan migrate`
6. `php -S 127.0.0.1:8000 -t public`, puis ouvrir http://127.0.0.1:8000

Avec UniServer Zero, ajouter `-c chemin\vers\php-cli.ini` à la commande de l'étape 6.
