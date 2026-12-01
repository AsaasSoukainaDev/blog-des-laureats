---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Sprint Planning & Exécution"
footer: "Asaas Soukayna | Solicode Tanger"
---

# Planifier et Piloter un Sprint

### Projet : Gestion des Disciplines (Salle de Sport)

- **Apprenante** : Asaas Soukayna
- **Encadrant** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# Sommaire

1. Le Sprint Goal (L'objectif)
2. Le Sprint Backlog (Les User Stories)
3. Le découpage en micro-tâches
4. Le tableau Kanban (Pilotage visuel)
5. Le Daily Scrum (Rituel de 15 min)

---

# 1. Le Sprint Goal

**Quel est l'objectif de notre première semaine ?**

> *"Permettre à l'administrateur de consulter et d'ajouter des disciplines sportives de manière fiable et sécurisée, afin de constituer le catalogue initial de la salle."*

**Valeur apportée** : L'administrateur (Karim) peut enfin gérer son catalogue sans Excel.

---

# 2. Le Sprint Backlog

**Les User Stories sélectionnées (Must Have) :**

| ID | User Story | Story Points |
| :--- | :--- | :--- |
| US-01 | Consulter la liste des disciplines | 2 SP |
| US-02 | Ajouter une discipline avec validation | 3 SP |
| US-03 | Associer une science à une discipline | 3 SP |

**Total du Sprint 1 : 8 Story Points.**

---

# 3. Découpage en micro-tâches (1 à 3h)

**US-02 : Ajouter une discipline (3 SP)**
- Tâche 2.1 : Créer le formulaire (1h).
- Tâche 2.2 : Coder la validation `libellé >= 4` (1h).
- Tâche 2.3 : Écrire la requête INSERT dans le DAO (1h).
- Tâche 2.4 : Gérer la route POST (1h).
- Tâche 2.5 : Tester via Postman (1h).

*Découper permet de suivre l'avancement heure par heure.*

---

# 4. Le Tableau Kanban

**Pilotage visuel du flux de travail :**

| À faire | En cours (WIP : 2 max) | À tester | Terminé |
| :--- | :--- | :--- | :--- |
| Tâche 2.3 | Tâche 2.2 | Tâche 1.2 | Tâche 1.1 |
| Tâche 2.4 | Tâche 2.1 | | |
| Tâche 2.5 | | | |

**Règle WIP** : On ne commence pas une nouvelle tâche si la colonne "En cours" est pleine.

---

# 5. Le Daily Scrum (15 minutes)

**Les 3 questions rituelles :**
1. Qu'ai-je fait hier ?
2. Que vais-je faire aujourd'hui ?
3. Ai-je des blocages ?

**Simulation d'un blocage :**
- *"Je suis bloqué sur le DAO, j'ai une erreur `Access denied` à MySQL."*
- *"Vérifie le mot de passe dans `Database.php` et le port 3307."* → Obstacle levé.

---

# Conclusion

- Le **Sprint Goal** donne le cap.
- Le **Sprint Backlog** liste les US à livrer.
- Les **micro-tâches** permettent un suivi fin.
- Le **Kanban** et le **Daily** assurent la transparence.

**Prêt à démarrer le Sprint 1 !**