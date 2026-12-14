# Découvrir la planification et le suivi d'un Sprint

**Projet : Gestion des disciplines d'une salle de sport**

## 1. Les notions essentielles

- **Sprint Planning :** réunion organisée au début du Sprint pour définir l'objectif et choisir le travail à réaliser.
- **Sprint Goal :** objectif principal que l'équipe souhaite atteindre à la fin du Sprint.
- **Sprint Backlog :** ensemble des éléments sélectionnés pour le Sprint et des tâches nécessaires à leur réalisation.
- **Kanban :** tableau visuel qui permet de suivre l'avancement des tâches avec les colonnes « À faire », « En cours » et « Terminé ».

## 2. Sprint Goal — Sprint 1

> Permettre à l'administrateur de consulter les disciplines et d'en ajouter une en choisissant sa science de rattachement. Les informations doivent être enregistrées dans MySQL.

**Résultat attendu :** l'administrateur peut afficher le catalogue et ajouter une discipline associée à une science.

## 3. Sprint Backlog : 3 tâches

| ID | User Story liée | Tâche technique | Résultat attendu |
|---|---|---|---|
| T1 | US-01 — Consulter les disciplines | Créer la requête DAO et la route GET pour récupérer et afficher les disciplines avec leur science. | La liste des disciplines s'affiche. |
| T2 | US-02 / US-03 — Ajouter et associer | Créer le formulaire avec les champs libellé, description et une liste déroulante des sciences. | Le formulaire permet de saisir une discipline et de choisir une science. |
| T3 | US-02 / US-03 — Ajouter et associer | Valider les données, enregistrer la discipline et son `id_science` via la route POST, puis tester l'API. | La discipline est enregistrée correctement dans MySQL. |

## 4. Suivi avec le tableau Kanban

Exemple du tableau au début du Sprint :

À faire	En cours	Terminé
—	—	T1 — Afficher les disciplines
—	—	T2 — Créer le formulaire
—	—	T3 — Enregistrer et tester

Pendant le Sprint, les tâches sont déplacées selon leur avancement : de « À faire » vers « En cours », puis vers « Terminé ».

## Conclusion

Le **Sprint Planning** permet de préparer le Sprint. Le **Sprint Goal** donne un objectif commun, le **Sprint Backlog** liste le travail à réaliser et le **Kanban** permet de suivre son avancement.
