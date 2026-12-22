# ADR-01 — Choix de l'architecture MVC + Couche Service

- **Projet :** Blog des Lauréats
- **Décision :** Architecture MVC + Couche Service
- **Fonctionnalité concernée :** Consultation d'un article publié (US-01)
- **Statut :** Acceptée

## 1. Contexte

Dans le cadre du Sprint 1, nous devons réaliser la fonctionnalité **US-01 : Consulter un article publié**.

Cette fonctionnalité permet à un lecteur d'afficher un article complet afin de découvrir l'expérience et les conseils d'un lauréat.

Une première approche pourrait consister à placer toutes les opérations dans le Contrôleur : récupération de l'article, vérification de son statut, application des règles métier et préparation des informations à afficher.

Cependant, cette organisation risque de rendre le Contrôleur trop volumineux et difficile à maintenir.

Nous avons donc besoin d'une architecture qui sépare clairement les responsabilités et facilite les tests et les évolutions futures.

## 2. Décision

Nous choisissons d'adopter une architecture **MVC + Couche Service**.

Cette organisation conserve les trois composants MVC (Modèle, Vue et Contrôleur) et ajoute une couche Service entre le Contrôleur et le Modèle.

### 2.1 Schéma de l'architecture

```mermaid
flowchart LR
    U["Utilisateur / Navigateur"]
    C["Contrôleur"]
    S["Couche Service"]
    M["Modèle"]
    DB[("Base de données")]
    V["Vue"]

    U --> C
    C --> S
    S --> M
    M --> DB
    C --> V
    V --> U
```

### 2.2 Responsabilités des couches

| Couche | Responsabilité |
|---|---|
| **Modèle** | Représenter les données métier et participer à leur accès. |
| **Vue** | Présenter les informations de l'article au lecteur. |
| **Contrôleur** | Recevoir la requête, appeler le Service et retourner la réponse adaptée. |
| **Couche Service** | Centraliser les règles métier et coordonner les opérations nécessaires à la consultation. |
| **Base de données** | Stocker les articles et leurs informations. |

### 2.3 Application à la consultation d'un article

Pour la fonctionnalité US-01, le fonctionnement sera le suivant :

1. Le lecteur demande à consulter un article.
2. Le Contrôleur reçoit la demande et transmet l'identifiant au Service.
3. Le Service récupère l'article à travers le Modèle.
4. Le Service vérifie que l'article existe et qu'il est publié.
5. Le Service prépare les informations nécessaires à la consultation.
6. Le Contrôleur retourne la Vue avec les informations de l'article.
7. La Vue affiche le contenu de l'article au lecteur.

Le Contrôleur reste donc mince : il ne contient pas directement les règles métier.

## 3. Conséquences

### 3.1 Avantages

- **Séparation des responsabilités :** chaque couche possède un rôle précis.
- **Contrôleur mince :** le Contrôleur ne contient pas toute la logique métier.
- **Facilité de test :** les règles métier peuvent être testées indépendamment du Contrôleur.
- **Maintenabilité :** les modifications sont plus faciles à réaliser sans affecter toute l'application.
- **Réutilisabilité :** un Service peut être utilisé par plusieurs Contrôleurs ou fonctionnalités.

### 3.2 Limites

- **Fichiers supplémentaires :** il faut créer et maintenir des fichiers Service.
- **Complexité initiale :** cette organisation demande une meilleure compréhension des responsabilités de chaque couche.
- **Cas simples :** pour une opération très simple, l'ajout d'un Service peut sembler inutile.

Malgré ces limites, cette architecture est adaptée à notre projet, car elle facilite l'évolution des fonctionnalités et la maintenance du code.

## Conclusion

Nous retenons l'architecture **MVC + Couche Service** pour le projet Blog des Lauréats.

Ce choix permet de séparer la présentation, la coordination, les règles métier et l'accès aux données. Il nous aidera à développer une application organisée, testable et facile à faire évoluer.