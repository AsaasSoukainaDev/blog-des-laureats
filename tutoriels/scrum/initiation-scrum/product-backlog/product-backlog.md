# Product Backlog : Gestion des Disciplines (Salle de Sport)

## 1. Principes & Règles de Gestion
Le Product Backlog est la liste ordonnée de toutes les fonctionnalités du projet. Il est priorisé selon la méthode **MoSCoW** (Must, Should, Could, Won't) et estimé en **Story Points** (suite de Fibonacci : 1, 2, 3, 5, 8).
Le format des User Stories respecte la norme : *"En tant que [Persona], je veux [Action] afin de [Bénéfice]."*

## 2. Épopées (Epics)
Le projet est découpé en 2 épopées principales :
*   **Epic 1 : Gestion du catalogue des disciplines** (Consulter, Ajouter, Classifier).
*   **Epic 2 : Gestion de l'interface d'administration** (Sécurité, Ergonomie).

---

## 3. Product Backlog Ordonné (Priorisation MoSCoW)

### 🔴 A. Must Have (Cœur du MVP — Sprint 1)
*Ces fonctionnalités sont indispensables pour que le système fonctionne.*

**US-01 : Consulter la liste des disciplines**
*   **Énoncé :** En tant que **Karim (Administrateur)**, je souhaite **consulter la liste des disciplines** afin de **vérifier l'offre actuelle de la salle**.
*   **Critères d'acceptation :**
    1. La liste affiche l'ID, le libellé et la description.
    2. Le tri est effectué par ID croissant.
    3. Si la base est vide, un message "Aucune discipline" s'affiche.
*   **Estimation :** 2 Story Points.
*   **Epic :** Epic 1.

**US-02 : Ajouter une discipline avec validation**
*   **Énoncé :** En tant que **Karim (Administrateur)**, je souhaite **ajouter une nouvelle discipline** afin de **développer l'offre de la salle**.
*   **Critères d'acceptation :**
    1. Le formulaire contient un champ Libellé et Description.
    2. Le libellé doit contenir au moins 4 caractères (sinon, message d'erreur).
    3. La discipline est sauvegardée dans MySQL.
    4. Un message de succès s'affiche sans recharger la page.
*   **Estimation :** 3 Story Points.
*   **Epic :** Epic 1.

**US-03 : Associer une discipline à une science**
*   **Énoncé :** En tant que **Karim (Administrateur)**, je souhaite **choisir la science de rattachement** afin de **classifier correctement la discipline**.
*   **Critères d'acceptation :**
    1. Une liste déroulante affiche les sciences existantes.
    2. Le champ `id_science` est obligatoire.
    3. La relation est enregistrée dans la table `discipline`.
*   **Estimation :** 3 Story Points.
*   **Epic :** Epic 1.

---

### 🟡 B. Should Have (Consolidation — Sprint 2)
*Fonctionnalités importantes mais non bloquantes pour le MVP.*

**US-04 : Modifier une discipline existante**
*   **Énoncé :** En tant que **Karim (Administrateur)**, je souhaite **modifier les informations d'une discipline** afin de **corriger les erreurs de saisie**.
*   **Critères d'acceptation :** 
    1. Formulaire pré-rempli avec les données existantes.
    2. Validation des 4 caractères minimum.
    3. Mise à jour effective en base de données.
*   **Estimation :** 3 Story Points.
*   **Epic :** Epic 1.

**US-05 : Supprimer une discipline**
*   **Énoncé :** En tant que **Karim (Administrateur)**, je souhaite **supprimer une discipline** afin de **retirer les activités qui ne sont plus proposées**.
*   **Critères d'acceptation :** 
    1. Demande de confirmation avant suppression.
    2. Suppression effective de la base MySQL.
*   **Estimation :** 2 Story Points.
*   **Epic :** Epic 1.

---

### 🟢 C. Could Have (Optionnel — Si la vélocité le permet)
*Fonctionnalités de confort.*

**US-06 : Barre de recherche**
*   **Énoncé :** En tant que **Karim**, je souhaite **rechercher une discipline par son nom** afin de **la trouver plus rapidement**.
*   **Critères d'acceptation :** 
    1. Champ de recherche visible sur l'interface.
    2. Filtrage dynamique de la liste des disciplines.
*   **Estimation :** 2 Story Points.

---

### ⚫ D. Won't Have (Exclu du périmètre actuel)

*   **US-07 : Authentification et gestion des rôles** (Admin/Coach). *Reporté pour des raisons de complexité du MVP.*
*   **US-08 : Gestion complète des séances et des coachs.** *Fait partie des prochains modules du projet.*
*   **US-09 : Upload d'images** pour illustrer les disciplines. *Non prioritaire.*

---

## 4. Grilles Qualité

### ✅ Definition of Ready (DoR) — Prêt à être développé
*Une User Story est prête quand :*
*   Elle respecte le format "En tant que... je veux... afin de...".
*   Ses critères d'acceptation sont clairs et testables.
*   Elle est estimée en Story Points (taille max : 8).
*   Les dépendances techniques (ex: table MySQL) sont prêtes.

### 🏁 Definition of Done (DoD) — Terminé
*Une User Story est terminée quand :*
*   Le code PHP respecte l'architecture MVC (Controller → Service → DAO).
*   Les exceptions métier sont gérées (ex: libellé < 4 caractères).
*   Les tests manuels (GET/POST via l'API) fonctionnent.
*   L'interface s'affiche sans erreur sur mobile (responsive).
*   Le Product Owner a validé la fonctionnalité.