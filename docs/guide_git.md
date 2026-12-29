# Guide Git de l'équipe

## Règles

1. **On ne travaille jamais directement sur `main`** (sauf le commit initial KAN-4).
2. **Une branche par membre** : `feature/<prenom-nom>`.
3. **Chaque commit commence par la clé Jira** : `KAN-13 Formulaire de demande de document`.
   Jira relie automatiquement le commit à la tâche (panneau *Development*).
4. **Une Pull Request par branche**, mergée avec « Create a merge commit » pour garder les commits de chacun.
5. Chaque membre ne modifie que **ses propres fichiers** → pas de conflits.

## Configuration une seule fois

```bash
git config --global user.name "Prénom Nom"
git config --global user.email "email-du-compte-github@exemple.com"
```

L'email doit être celui de votre compte GitHub, sinon vos commits ne seront pas comptés dans vos contributions.

## Cycle de travail

```bash
git clone https://github.com/uthmanefr/e-scolarite.git
cd e-scolarite
git checkout -b feature/prenom-nom

# ... modifications ...
git add <fichiers>
git commit -m "KAN-xx Description courte"

git push -u origin feature/prenom-nom
```

Puis sur GitHub : **Compare & pull request** → titre avec les clés Jira → **Create pull request** → **Merge**.

## Récupérer le travail des autres

```bash
git checkout main
git pull
```

## Ordre de fusion conseillé

1. Othmane — KAN-4 (structure + Docker), directement sur `main`
2. Ilyass — KAN-7 à KAN-9 (mise en page + base de données : nécessaires à toutes les pages)
3. Othmane (KAN-5), Ilyas, Omar, Marouane — dans n'importe quel ordre
4. Othmane — KAN-6 (README, intégration finale)
