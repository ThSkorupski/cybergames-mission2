# Schéma de la base de données

Base MySQL `cybergames_mission2_laravel`, créée par les migrations Laravel (`database/migrations/`).

```mermaid
erDiagram
    users ||--o{ vouchers : "possède (client_id)"
    users ||--o{ vouchers : "attribue (attribue_par_id)"
    categories_machines ||--o{ machines : "classe"
    categories_machines ||--o{ forfaits : "vise"
    categories_machines ||--o{ vouchers : "vise"
    forfaits ||--o{ vouchers : "sert de modèle"
    machines |o--o{ vouchers : "accueille"
    machines ||--o{ jeu_machine : "a"
    jeux ||--o{ jeu_machine : "est installé"

    users {
        bigint id PK
        varchar nom
        varchar prenom
        varchar pseudo UK "facultatif"
        varchar email UK
        varchar password "haché"
        varchar role "client, personnel, admin"
        boolean actif
    }
    categories_machines {
        bigint id PK
        varchar libelle UK
        text description "facultatif"
    }
    machines {
        bigint id PK
        varchar nom UK
        bigint categorie_id FK
        varchar statut "disponible, maintenance, hors_service"
    }
    jeux {
        bigint id PK
        varchar titre UK
        varchar editeur "facultatif"
    }
    jeu_machine {
        bigint jeu_id PK, FK
        bigint machine_id PK, FK
    }
    forfaits {
        bigint id PK
        varchar nom
        int duree_minutes
        decimal prix
        bigint categorie_id FK
        boolean actif "false = archivé"
    }
    vouchers {
        bigint id PK
        varchar code UK
        bigint client_id FK
        bigint forfait_id FK
        int duree_minutes "copie du forfait"
        bigint categorie_id FK "copie du forfait"
        bigint attribue_par_id FK
        datetime date_attribution
        datetime date_expiration
        datetime date_debut "vide si non démarré"
        datetime date_fin "vide si non démarré"
        bigint machine_id FK "vide si non démarré"
    }
```

Les tables métier ont aussi les colonnes `created_at` et `updated_at` de Laravel (sauf `jeu_machine`).

## Choix de modélisation

| Choix | Raison |
| --- | --- |
| Une seule table `users` avec un rôle | Clients, personnel et administrateurs se connectent de la même façon |
| `duree_minutes` et `categorie_id` recopiés dans `vouchers` | Modifier un forfait ne change pas les vouchers déjà donnés |
| Pas de statut « occupée » sur `machines` | Il se déduit d'un voucher dont `date_fin` n'est pas passée : la machine se libère toute seule |
| Pas de statut sur `vouchers` | Non utilisé, en cours, terminé ou expiré se calculent à partir des dates |
| Table `jeu_machine` | Une machine a plusieurs jeux et un jeu est installé sur plusieurs machines |
| Suppression restreinte sur les clés étrangères de `vouchers` | La base refuse d'effacer ce qui fait partie de l'historique |
| Index sur (`machine_id`, `date_fin`) | Accélère la question « cette machine est-elle occupée ? » |

## Tables techniques de Laravel

`migrations`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` et `password_reset_tokens` sont fournies par le framework et ne portent pas de données métier.
