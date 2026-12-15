# User Flow — Blog des Lauréats

## 1. Objectif

Ce diagramme présente le parcours d'un visiteur qui souhaite trouver et lire un article sur le Blog des Lauréats.

## 2. Scénario principal

Le visiteur ouvre la page d'accueil, saisit un mot-clé ou choisit une catégorie, consulte les résultats et ouvre un article. Si aucun contenu ne correspond à sa recherche, un message lui propose de modifier sa recherche.

## 3. Diagramme du parcours utilisateur

```mermaid
flowchart TD
    A[Arriver sur la page d'accueil] --> B[Consulter les derniers articles]
    B --> C[Saisir un mot-clé ou choisir une catégorie]
    C --> D[Afficher les résultats]
    D --> E{Des articles sont-ils trouvés ?}
    E -->|Oui| F[Consulter la liste des articles]
    F --> G[Choisir un article]
    G --> H[Afficher le détail de l'article]
    H --> I[Lire l'article et consulter le profil de l'auteur]
    E -->|Non| J[Afficher le message Aucun résultat]
    J --> K[Modifier la recherche ou le filtre]
    K --> D
```

## 4. Cas particulier : aucun résultat

Lorsque la recherche ne retourne aucun article, le blog affiche un état vide avec un message clair. Le visiteur peut modifier son mot-clé ou choisir une autre catégorie, puis relancer la recherche.

## 5. Résultat attendu

Le visiteur peut trouver un article pertinent et consulter son contenu. Le parcours prévoit également le cas où aucun article ne correspond à sa recherche.
