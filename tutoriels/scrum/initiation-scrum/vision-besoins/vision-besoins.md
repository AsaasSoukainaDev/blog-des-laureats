# Vision Produit et expression des besoins — Gestion Salle de Sport

## 1. Présentation du projet
**Nom du projet :** Gestion des Disciplines (Salle de Sport)
**Type :** Application web de gestion (API PHP / MySQL)
**Objectif de l'atelier :** Définir la valeur du produit, les utilisateurs cibles, les besoins prioritaires et le périmètre de la première version.

Le projet permet aux administrateurs de gérer le catalogue des disciplines sportives (Yoga, Musculation, etc.) et de les classer par Science. L'application s'appuie sur deux entités principales :
*   **Science :** représente la classification (ex: Sciences du Sport).
*   **Discipline :** représente l'activité (ex: Yoga). C'est l'entité principale.
*   *(À venir : Séance et Coach).*

## 2. Vision Produit
### 2.1. Vision
Pour les administrateurs de salle de sport, **notre application** est un outil web de gestion qui permet de centraliser et d'organiser les disciplines et les séances de manière simple et rapide. Contrairement à la gestion manuelle sur papier ou Excel, **notre produit** offre une base de données relationnelle fiable, accessible instantanément via une API et une interface web.

### 2.2. Valeur apportée
*   **Pour l'administrateur (Karim) :** gagner du temps dans la gestion quotidienne et éviter les erreurs de saisie.
*   **Pour le coach (Sarah) :** consulter rapidement et facilement les disciplines disponibles pour préparer ses séances.

### 2.3. Problème auquel le produit répond
Une salle de sport qui gère ses activités sur papier ou via des tableurs Excel risque de perdre des informations, de faire des doublons ou de ne pas avoir une vision claire de son catalogue. Notre produit rassemble toutes les disciplines dans un seul système fiable et accessible.

## 3. Personas
### 3.1. Persona 1 — Karim, l'Administrateur
| Élément | Description |
| :--- | :--- |
| **Profil** | 35 ans, gérant de la salle de sport. |
| **Rôle** | Administrateur de l'application. |
| **Objectifs** | Avoir une vue d'ensemble sur toutes les disciplines, pouvoir en ajouter rapidement et s'assurer que les informations sont correctes. |
| **Besoins** | Une interface simple, un formulaire d'ajout clair et des contrôles de validation. |
| **Contraintes** | N'a pas beaucoup de temps, veut une interface qui ne bugue pas. |
| **Attentes** | Des messages de succès ou d'erreur clairs après chaque action. |
| **Phrase représentative** | *"Je veux gérer les disciplines facilement pour garder mon catalogue organisé."* |

### 3.2. Persona 2 — Sarah, la Coach
| Élément | Description |
| :--- | :--- |
| **Profil** | 28 ans, coach sportive. |
| **Rôle** | Utilisatrice consultante. |
| **Objectifs** | Consulter rapidement la liste des disciplines pour savoir à quoi elle est rattachée et préparer ses séances. |
| **Besoins** | Un affichage clair et lisible, même sur téléphone. |
| **Contraintes** | Utilise son téléphone en salle, a besoin que l'affichage soit responsive. |
| **Attentes** | Des informations compréhensibles et une navigation fluide. |
| **Phrase représentative** | *"Je veux consulter les disciplines en un clic pour préparer mes cours."* |

## 4. User Stories
**US01 — Consulter la liste des disciplines**
*   **User Story :** En tant qu'**Administrateur**, je veux **consulter la liste de toutes les disciplines** afin de **vérifier l'offre de la salle**.
*   **Critères d'acceptation :**
    1. La liste affiche l'ID, le libellé et la description de chaque discipline.
    2. L'ordre d'affichage est trié par ID croissant.
    3. Si la base est vide, un message "Aucune discipline trouvée" s'affiche.
*   **Priorité :** Haute — MVP.

**US02 — Ajouter une nouvelle discipline**
*   **User Story :** En tant qu'**Administrateur**, je veux **ajouter une nouvelle discipline** afin de **développer l'offre de la salle**.
*   **Critères d'acceptation :**
    1. Le formulaire contient un champ "Libellé" et un champ "Description".
    2. Le libellé doit contenir au moins 4 caractères (sinon, message d'erreur).
    3. En cas de succès, une notification "Discipline ajoutée avec succès" s'affiche.
    4. La discipline est bien sauvegardée dans la base MySQL.
*   **Priorité :** Haute — MVP.

**US03 — Associer une discipline à une science**
*   **User Story :** En tant qu'**Administrateur**, je veux **choisir la science (classification) à laquelle appartient une discipline** afin de **mieux organiser le catalogue**.
*   **Critères d'acceptation :**
    1. Le formulaire d'ajout contient une liste déroulante des sciences existantes.
    2. Le champ `id_science` est obligatoire pour valider l'ajout.
*   **Priorité :** Haute — MVP.

**US04 — Modifier une discipline existante** *(Nouvelle US)*
*   **User Story :** En tant qu'**Administrateur**, je veux **modifier les informations d'une discipline** afin de **corriger les erreurs de saisie**.
*   **Critères d'acceptation :**
    1. Le formulaire est pré-rempli avec les données existantes.
    2. La validation des 4 caractères s'applique aussi à la modification.
    3. La mise à jour est effective en base MySQL.
*   **Priorité :** Moyenne — Sprint 2.

**US05 — Supprimer une discipline** *(Nouvelle US)*
*   **User Story :** En tant qu'**Administrateur**, je veux **supprimer une discipline** afin de **retirer les activités qui ne sont plus proposées**.
*   **Critères d'acceptation :**
    1. Une demande de confirmation s'affiche avant la suppression.
    2. La suppression est effective en base MySQL et la liste se met à jour.
*   **Priorité :** Moyenne — Sprint 2.

## 5. Définition du MVP
Le MVP (Minimum Viable Product) est la première version utilisable du produit.

### 5.1. Fonctionnalités incluses dans le MVP
| Fonctionnalité | Utilisateur concerné | Valeur apportée |
| :--- | :--- | :--- |
| Consulter la liste des disciplines | Karim (Admin) | Voir l'offre actuelle. |
| Ajouter une discipline avec validation | Karim (Admin) | Développer l'offre. |
| Associer une discipline à une science | Karim (Admin) | Classifier correctement. |

### 5.2. Fonctionnalités reportées aux versions futures
| Fonctionnalité future | Raison du report |
| :--- | :--- |
| Modifier et supprimer | Consolidation du catalogue. |
| Gestion des Séances et Coachs | Nécessite un module supplémentaire. |
| Authentification | Complexité technique (sécurité). |
| Upload d'images | Non indispensable pour valider le MVP. |