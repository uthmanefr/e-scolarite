# E-Scolarité — Services pour les étudiants

Plateforme web de demande et de suivi en ligne des documents administratifs (attestations, relevés de notes, conventions de stage), avec un espace administration pour le service de scolarité.

Projet de génie logiciel 2026-2027.

## Fonctionnalités

**Espace étudiant**
- Connexion par **email + N° Apogée + CIN**, vérifiés en même temps dans la table des étudiants
- Formulaire de demande avec des **informations supplémentaires selon le type de document** :
  attestation de scolarité, attestation de réussite, relevé de notes, convention de stage
- Nouvelle vérification de l'email, de l'Apogée et du CIN au moment de l'enregistrement (message d'erreur si ça ne correspond pas)
- Email de confirmation et page récapitulative avec la référence de la demande
- Suivi des demandes (en attente / acceptée / refusée avec motif)
- **Réclamations** en cas de retard ou de refus, avec suivi des réponses

**Espace administration** (login + mot de passe)
- **Tableau de bord** : statistiques (acceptées, refusées, en attente), graphiques, activité récente
- **Demandes regroupées par type** : aperçu ou téléchargement du document PDF, **validation** (le document est envoyé par email) ou **refus** avec une raison (envoyée par email)
- **Historique** des demandes acceptées et refusées avec filtres (recherche, statut, type, période) et export CSV
- **Réclamations** : réponse à l'étudiant (par email et dans son espace)

## Technologies

| Couche | Choix |
|---|---|
| Front | HTML, CSS, JavaScript (sans framework), Chart.js |
| Back | PHP 8.2 (PDO) |
| Base de données | MySQL 8 |
| Environnement | Docker : Apache + PHP, MySQL, phpMyAdmin, Mailpit |

Les documents PDF sont générés par un petit générateur PHP intégré (`app/includes/pdf.php`), sans bibliothèque externe.

## Installation (Docker)

Prérequis : [Docker Desktop](https://www.docker.com/products/docker-desktop/) installé et démarré.

```bash
git clone https://github.com/uthmanefr/e-scolarite.git
cd e-scolarite
docker compose up -d --build
```

Au premier démarrage, MySQL exécute `database/init.sql`, qui crée les tables et les données de démonstration. Cela prend environ 30 secondes.

| Service | Adresse |
|---|---|
| Application | http://localhost:8080 |
| Boîte mail de test (Mailpit) | http://localhost:8025 |
| phpMyAdmin | http://localhost:8081 |

Tous les emails envoyés par l'application (confirmations, documents, refus, réponses) arrivent dans **Mailpit** : aucun email n'est envoyé réellement.

Commandes utiles :

```bash
docker compose logs -f web                        # voir les erreurs PHP
docker compose down                               # arrêter
docker compose down -v && docker compose up -d    # réinitialiser la base de données
docker compose exec web php /var/www/tests/run.php   # lancer les tests automatisés
```

## Comptes de démonstration

**Administration** — http://localhost:8080/admin/login.php

| Identifiant | Mot de passe |
|---|---|
| `admin` | `admin123` |
| `scolarite` | `scolarite2026` |

**Étudiants** — http://localhost:8080/login.php

| Étudiant | Email | N° Apogée | CIN |
|---|---|---|---|
| Othmane Farhan | othmane.farhan@etu.escolarite.ma | 20230001 | BK100001 |
| Ilyass Cherradi | ilyass.cherradi@etu.escolarite.ma | 20230002 | BE200002 |
| Ilyas Garhani | ilyas.garhani@etu.escolarite.ma | 20230003 | BH300003 |
| Omar Hajji | omar.hajji@etu.escolarite.ma | 20230004 | BJ400004 |
| Marouane Elghazouani | marouane.elghazouani@etu.escolarite.ma | 20230005 | BL500005 |

Sept autres étudiants sont dans `database/init.sql`.

## Structure du projet

```
e-scolarite/
├── docker-compose.yml        Services Docker
├── docker/php/               Image PHP + Apache (envoi des emails via msmtp → Mailpit)
├── database/init.sql         Tables + données de démonstration
├── app/                      Racine du site (montée dans /var/www/html)
│   ├── index.php             Accueil
│   ├── login.php             Connexion étudiant
│   ├── etudiant/             Espace étudiant (espace, demande, réclamations)
│   ├── admin/                Espace administration (dashboard, demandes, historique, réclamations)
│   ├── includes/             Code partagé
│   │   ├── bootstrap.php     Chargé en premier par chaque page
│   │   ├── data/             Accès à la base (une fonction par requête)
│   │   ├── header.php, sidebar.php, footer.php
│   │   ├── demande_champs.php, validation_demande.php
│   │   ├── pdf.php, documents.php
│   │   └── mailer.php, notifications.php
│   └── assets/               CSS, JavaScript, Chart.js
├── tests/                    Tests automatisés (php tests/run.php)
└── docs/                     Architecture, plan de tests, guide Git
```

Plus de détails dans [`docs/architecture.md`](docs/architecture.md).

## Équipe et répartition (Jira : projet E-Scolarité)

| Membre | Tâches Jira | Partie |
|---|---|---|
| Othmane Farhan | KAN-4, KAN-5, KAN-6 | Structure et Docker, authentification, intégration et README |
| Ilyass Cherradi | KAN-7, KAN-8, KAN-9 | Mise en page commune, espace étudiant, base de données |
| Ilyas Garhani | KAN-10, KAN-11, KAN-12 | Tableau de bord, graphiques et activité, tests |
| Omar Hajji | KAN-13, KAN-14, KAN-15 | Formulaire de demande, validation et traitement, notifications |
| Marouane Elghazouani | KAN-16, KAN-17, KAN-18 | Historique et filtres, réclamations |

Méthode de travail : une branche par membre, des commits qui portent la clé Jira (`KAN-xx`), une Pull Request par branche. Voir [`docs/guide_git.md`](docs/guide_git.md).

## Sécurité

- Requêtes SQL préparées (PDO), aucune concaténation de données utilisateur
- Échappement HTML systématique (`e()`)
- Jeton CSRF sur tous les formulaires
- Mots de passe administrateur hachés (bcrypt)
- Sessions régénérées à la connexion ; un étudiant ne voit que ses propres demandes
- Dossiers `includes/`, `config/` et `storage/` inaccessibles depuis le navigateur (`.htaccess`)
