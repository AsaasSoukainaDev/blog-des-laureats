# Atelier : Planifier, découper et piloter un Sprint
## Projet global : Gestion de Salle de Sport (Catalogue & Séances)

### 1. Les notions fondamentales

*   **Sprint Goal** : Une phrase courte qui résume la valeur métier livrée à la fin du Sprint (ex: "Permettre aux administrateurs de gérer l'intégralité du catalogue des disciplines et des sciences").
*   **Micro-tâches techniques** : Découpage d'une User Story en tâches de **1h à 1h30 maximum** (ex: "Créer la table SQL", "Coder le Controller", "Créer l'interface HTML"). Cela permet de suivre l'avancement sans se perdre dans une grosse tâche.
*   **Tableau Kanban** : Un tableau visuel (À faire, En cours, À tester, Terminé).
    *   **Règle WIP (Work In Progress)** : On limite le nombre de tâches en cours (ex: max 2) pour éviter que l'équipe ne s'éparpille. On finit ce qu'on a commencé avant de prendre du neuf.
*   **Daily Scrum** : Réunion de 15 minutes debout. Chaque membre répond à 3 questions : *Qu'ai-je fait hier ? Que vais-je faire aujourd'hui ? Ai-je des blocages ?*

---

### 2. Le Sprint Goal (Objectif global du Sprint 1)

> **"Permettre aux administrateurs de la salle de sport de gérer l'intégralité du catalogue (Disciplines et Sciences) via une interface web, tout en préparant l'architecture pour l'ajout futur des Séances et des Coachs."**

---

### 3. Le Sprint Backlog (L'ensemble des fonctionnalités visées)

Même si nous ne codons pas tout en une semaine, le Sprint Backlog doit refléter **le produit final**. Voici les User Stories sélectionnées pour ce premier Sprint (incluant la préparation des entités futures) :

*   **US-01** : Gérer les Sciences (Créer, Lister) - *Nouveau*
*   **US-02** : Gérer les Disciplines (Créer, Lister, Modifier, Supprimer) - *CRUD complet*
*   **US-03** : Associer une Discipline à une Science - *Relation*
*   **US-04** : Gérer les Coachs (Créer, Lister) - *Anticipation*
*   **US-05** : Gérer les Séances (Créer, Lister, Associer à un Coach et une Discipline) - *Anticipation*

---

### 4. Découpage en micro-tâches techniques (max 1h30)

*Voici le découpage détaillé pour les 3 premières User Stories du Sprint.*

**US-01 : Consulter la liste des disciplines (2 SP)**
*   [ ] Tâche 1.1 : Créer la table `discipline` dans MySQL (30 min).
*   [ ] Tâche 1.2 : Coder la méthode `afficherTous()` dans `DisciplineDAO` (1h).
*   [ ] Tâche 1.3 : Créer la route GET dans `api.php` et la méthode `lister()` dans le Controller (1h).
*   [ ] Tâche 1.4 : Coder la fonction JS `AfficherDisciplines()` avec Fetch API (1h).
*   [ ] Tâche 1.5 : Intégrer le tableau HTML et les classes Tailwind pour l'affichage (1h).

**US-02 : Ajouter une discipline (3 SP)**
*   [ ] Tâche 2.1 : Créer le formulaire HTML d'ajout avec les champs requis (1h).
*   [ ] Tâche 2.2 : Ajouter la validation `mb_strlen >= 4` dans `BaseService` (30 min).
*   [ ] Tâche 2.3 : Coder la méthode `ajouter()` dans `DisciplineDAO` (requête préparée) (1h).
*   [ ] Tâche 2.4 : Créer la route POST dans `api.php` et la méthode `ajouter()` dans le Controller (1h).
*   [ ] Tâche 2.5 : Gérer les exceptions (`try/catch`) et renvoyer le JSON de succès/erreur (1h).
*   [ ] Tâche 2.6 : Tester l'ajout via Postman (30 min).

**US-03 : Associer une science (3 SP)**
*   [ ] Tâche 3.1 : Modifier la table `discipline` pour ajouter `id_science` (FK) (30 min).
*   [ ] Tâche 3.2 : Coder la méthode `getAllSciences()` dans `ScienceDAO` (1h).
*   [ ] Tâche 3.3 : Ajouter la liste déroulante `<select>` dans le formulaire (1h).
*   [ ] Tâche 3.4 : Modifier la méthode `ajouter()` du DAO pour insérer `id_science` (1h).
*   [ ] Tâche 3.5 : Modifier la méthode `lister()` du Controller pour faire la jointure (1h).
*   [ ] Tâche 3.6 : Tester l'affichage de la science dans le tableau (30 min).

---

### 5. Le Tableau Kanban et la règle WIP

| À faire (To Do) | En cours (Doing) - **WIP : 2 max** | À tester (Review) | Terminé (Done) |
| :--- | :--- | :--- | :--- |
| Tâche 2.5 | Tâche 2.4 | Tâche 2.3 | Tâche 1.1 |
| Tâche 2.6 | Tâche 2.2 | Tâche 1.5 | Tâche 1.2 |
| Tâche 3.1 | | Tâche 3.2 | Tâche 1.3 |
| Tâche 3.2 | | | Tâche 1.4 |

*Le WIP à 2 empêche l'équipe de commencer la Tâche 2.5 alors que la Tâche 2.4 n'est pas encore finie.*

---

### 6. Simulation d'un Daily Scrum (Levée d'obstacle)

**Contexte** : Le développeur travaille sur l'US-03 (Relation Discipline/Science).

*   **Hier** : "J'ai fini la table SQL `discipline` et j'ai commencé le `DisciplineService`."
*   **Aujourd'hui** : "Je vais coder la méthode `ajouter()` dans le `DisciplineDAO` pour insérer l'`id_science`."
*   **Blocage** : "Je suis bloqué. L'ajout de la science fonctionne dans la table, mais l'affichage dans l'interface me renvoie une erreur 500. Je pense que mon `DisciplineService` n'arrive pas à récupérer le nom de la science."

**Résolution de l'obstacle** :
*   *Le Scrum Master intervient :* "As-tu vérifié ta requête SQL dans le DAO ? C'est probablement une jointure (`JOIN`) manquante entre les tables `discipline` et `science`."
*   *Le développeur corrige :* Il ajoute le `JOIN` dans le DAO et débloque la situation.