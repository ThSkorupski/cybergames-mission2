# Schéma du site

## Parcours

```mermaid
flowchart TD
    L["Connexion<br/>/login"] --> A{"Rôle du compte ?"}
    A -->|"client"| EC["Mon espace<br/>/"]
    A -->|"personnel ou admin"| TB["Tableau de bord<br/>/personnel"]

    EC --> CH["Choisir une machine<br/>/mes-vouchers/{voucher}"]
    CH -->|"Démarrer"| EC

    TB --> CL["Clients"]
    TB --> MA["Machines"]
    TB --> FO["Forfaits"]
    TB --> VO["Vouchers"]
    MA --> CA["Catégories"]
    MA --> JE["Jeux"]

    CL --> CLF["Créer / modifier"]
    MA --> MAF["Créer / modifier"]
    FO --> FOF["Créer / modifier"]
    VO --> VOF["Attribuer / corriger la durée"]
    CA --> CAF["Créer / modifier"]
    JE --> JEF["Créer / modifier"]
```

La déconnexion est disponible dans le menu de toutes les pages.

## Pages et adresses

| Page | Adresse | Accès |
| --- | --- | --- |
| Connexion | `/login` | Visiteur |
| Accueil (espace client, ou renvoi vers le tableau de bord) | `/` | Connecté |
| Choix de la machine | `/mes-vouchers/{voucher}` | Propriétaire du voucher |
| Démarrage (envoi du formulaire) | `POST /mes-vouchers/{voucher}/demarrer` | Propriétaire du voucher |
| Tableau de bord | `/personnel` | Personnel |
| Comptes clients | `/personnel/clients` | Personnel |
| Machines | `/personnel/machines` | Personnel |
| Catégories de machines | `/personnel/categories` | Personnel |
| Jeux | `/personnel/jeux` | Personnel |
| Forfaits | `/personnel/forfaits` | Personnel |
| Vouchers | `/personnel/vouchers` | Personnel |

Chaque rubrique du personnel suit les mêmes adresses Laravel :

| Action | Méthode et adresse (exemple avec les clients) |
| --- | --- |
| Liste | `GET /personnel/clients` |
| Formulaire de création | `GET /personnel/clients/create` |
| Enregistrement | `POST /personnel/clients` |
| Formulaire de modification | `GET /personnel/clients/{client}/edit` |
| Mise à jour | `PUT /personnel/clients/{client}` |
| Suppression | `DELETE /personnel/clients/{client}` |

## Contrôles à chaque requête

```mermaid
flowchart LR
    R["Requête"] --> AU{"auth<br/>connecté ?"}
    AU -->|"non"| LO["Page de connexion"]
    AU -->|"oui"| AC{"actif<br/>compte actif ?"}
    AC -->|"non"| LO
    AC -->|"oui"| PE{"personnel<br/>pour /personnel/*"}
    PE -->|"refusé"| E4["Erreur 403"]
    PE -->|"autorisé"| CO["Contrôleur"]
    CO --> VA["Validation des données"]
    VA --> BD[("MySQL")]
    CO --> VU["Vue Blade"]
```
