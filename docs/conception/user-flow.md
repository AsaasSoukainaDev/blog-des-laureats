# User Flow — Page d'accueil du Blog des Lauréats

## 1. Acteurs et objectifs

- **Youssef — Apprenant :** trouver et lire des articles qui l'aident à préparer son stage et ses entretiens techniques.
- **Sara — Lauréate :** accéder à son espace auteur pour rédiger et partager ses expériences.
- **Visiteur :** découvrir le Blog des Lauréats et consulter les articles publiés sans créer de compte.

## 2. Diagramme du parcours utilisateur

Le diagramme présente l'arrivée sur l'accueil, la recherche ou le filtrage, la consultation des cartes, l'accès à une lecture rapide ou au profil d'un lauréat, ainsi que les chemins particuliers.

```mermaid
flowchart TD
    A([Début]) --> B[Arriver sur la page d'accueil /]
    B --> C[Afficher la Navbar et la Hero Section]
    C --> D{Quelle action choisir ?}

    D -->|Espace Lauréat| E[Ouvrir /login]
    E --> F{Connexion réussie ?}
    F -->|Oui| G[Accéder à l'espace auteur]
    F -->|Non| H[Afficher un message d'erreur]
    H --> E

    D -->|Rechercher| I[Saisir un mot-clé]
    D -->|Filtrer| J[Choisir une catégorie]
    D -->|Parcourir| K[Afficher les derniers articles]

    I --> L[Afficher les résultats]
    J --> L
    K --> M[Afficher les cartes d'articles]
    L --> N{Des articles correspondent ?}
    N -->|Oui| M
    N -->|Non| O[Afficher l'état vide : aucun article trouvé]
    O --> P[Modifier la recherche ou réinitialiser les filtres]
    P --> I

    M --> Q{Que veut consulter l'utilisateur ?}
    Q -->|Lecture rapide| R[Ouvrir la modale de lecture]
    Q -->|Voir le lauréat| S[Ouvrir la fiche du lauréat]
    Q -->|Voir plus d'articles| T[Passer à la page suivante]
    T --> M
    R --> U[Fermer la modale et revenir aux articles]
    S --> V[Consulter le profil et ses articles]
```

## 3. Description des étapes

| Étape | Description |
|---|---|
| **Navbar** | Affiche le nom du blog, les liens de navigation et l'accès « Espace Lauréat » vers `/login`. Sur mobile, la navigation est accessible depuis un menu compact. |
| **Hero Section** | Présente le Blog des Lauréats et explique son objectif : partager les expériences et conseils des anciens. |
| **Recherche et filtres** | Youssef ou un visiteur saisit un mot-clé ou choisit une catégorie pour trouver un contenu. |
| **Cartes d'articles** | Présentent les informations essentielles : titre, extrait, catégorie, auteur et lien de consultation. |
| **Lecture rapide** | Une modale affiche un aperçu de l'article. L'utilisateur peut la fermer pour revenir à la liste. |
| **Fiche lauréat** | Présente le profil de l'auteur et permet de découvrir ses autres articles. |
| **Pagination** | Permet de consulter les autres pages d'articles lorsque la liste contient plusieurs résultats. |
| **Espace Lauréat** | Sara sélectionne « Espace Lauréat » et accède à la page de connexion `/login`. |

## 4. Cas particuliers et erreurs à prévoir

- **Aucun résultat :** afficher un message clair, par exemple « Aucun article ne correspond à votre recherche », avec une action pour modifier la recherche ou réinitialiser les filtres.
- **Erreur de chargement :** afficher un message indiquant que les articles n'ont pas pu être chargés et proposer de réessayer.
- **Connexion incorrecte :** rester sur `/login`, afficher un message explicite et permettre à Sara de réessayer.
- **Mobile :** adapter la Navbar, les filtres et les cartes à la largeur de l'écran ; les actions doivent rester faciles à utiliser.
- **Pagination :** conserver la recherche et les filtres lors du passage à la page suivante, si ces paramètres sont toujours disponibles.
- **Modale :** permettre de la fermer facilement et de retrouver la liste à l'endroit où l'utilisateur l'avait quittée.

## 5. Résumé

Le User Flow décrit les actions possibles depuis la page d'accueil du Blog des Lauréats. Youssef et les visiteurs peuvent rechercher, filtrer et consulter les articles ; Sara peut rejoindre son espace auteur via `/login`. Le diagramme prévoit aussi l'état vide, les erreurs et la navigation sur mobile.
