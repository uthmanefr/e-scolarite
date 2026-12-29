# Architecture

## Vue d'ensemble

```mermaid
flowchart LR
    E[Étudiant] -->|navigateur| W
    A[Administrateur] -->|navigateur| W
    subgraph Docker
        W[web<br>Apache + PHP 8.2] -->|PDO| DB[(db<br>MySQL 8)]
        W -->|mail via msmtp| M[mailpit<br>boîte mail de test]
        P[phpmyadmin] --> DB
    end
```

L'application suit une organisation simple en PHP procédural :

| Couche | Fichiers | Rôle |
|---|---|---|
| Pages | `app/*.php`, `app/etudiant/*.php`, `app/admin/*.php` | Affichent le HTML et traitent les formulaires |
| Données | `app/includes/data/*.php` | Toutes les requêtes SQL (une fonction par requête) |
| Métier | `validation_demande.php`, `documents.php`, `notifications.php` | Règles de validation, génération des PDF, emails |
| Mise en page | `header.php`, `sidebar.php`, `footer.php`, `assets/` | Interface commune |

Chaque page commence par `require_once .../includes/bootstrap.php`, qui démarre la session et charge la configuration, la connexion à la base, les fonctions utilitaires, l'authentification et tous les fichiers de `includes/data/`.

## Base de données

```mermaid
erDiagram
    etudiants ||--o{ demandes : fait
    etudiants ||--o{ reclamations : depose
    etudiants ||--o{ notes : obtient
    demandes ||--o{ reclamations : concerne
    admins ||--o{ demandes : traite
    admins ||--o{ reclamations : repond

    etudiants {
        int id PK
        string apogee
        string cin
        string email
        string nom
        string prenom
        string filiere
        string niveau
    }
    admins {
        int id PK
        string username
        string password_hash
        string nom
    }
    demandes {
        int id PK
        string reference
        int etudiant_id FK
        string type_document
        string details
        string statut
        string motif_refus
        datetime created_at
        datetime traitee_at
    }
    reclamations {
        int id PK
        int etudiant_id FK
        int demande_id FK
        string objet
        string message
        string statut
        string reponse
    }
    notes {
        int id PK
        int etudiant_id FK
        string semestre
        string module
        float note
    }
```

- `etudiants` est **pré-remplie** : elle sert à vérifier l'email, le N° Apogée et le CIN.
- `demandes.details` contient en JSON les informations supplémentaires propres à chaque type de document.
- `notes` sert à générer le relevé de notes.

## Parcours d'une demande

```mermaid
sequenceDiagram
    actor Etu as Étudiant
    participant App as E-Scolarité
    participant DB as Base de données
    actor Adm as Administrateur

    Etu->>App: Formulaire (email, Apogée, CIN, type + infos)
    App->>App: valider_demande()
    App->>DB: etudiant_find_by_credentials()
    alt les 3 informations correspondent
        App->>DB: demande_create() → statut « en attente »
        App-->>Etu: Confirmation + email
    else
        App-->>Etu: Message d'erreur
    end
    Adm->>App: Demandes regroupées par type
    Adm->>App: Voir le document (PDF)
    alt Valider
        App->>DB: statut « acceptée »
        App-->>Etu: Email avec le document PDF
    else Refuser (avec raison)
        App->>DB: statut « refusée » + motif
        App-->>Etu: Email avec la raison
    end
```

## Choix techniques

- **Pas de framework** : le projet reste lisible pour toute l'équipe et montre le fonctionnement de PHP/HTML/CSS/JS.
- **Générateur PDF intégré** (`includes/pdf.php`) : pas de dépendance Composer à installer.
- **Mailpit** : les emails sont visibles sans configurer de vrai serveur SMTP.
- **Une personne = des fichiers distincts** : aucun conflit Git au moment des merges.
