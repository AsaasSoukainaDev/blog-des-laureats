# Atelier : Sprint Review & Rétrospective
## Projet : Gestion des Disciplines (Salle de Sport)

### 1. Notions Essentielles

**Sprint Review (Produit)** : Démonstration en direct d'un logiciel fonctionnel devant les parties prenantes. Aucune slide. On vérifie la DoD et on valide/rejette les US. Objectif : recueillir des feedbacks.

**Sprint Retrospective (Équipe)** : Réunion interne (sans les parties prenantes). On analyse le fonctionnement de l'équipe autour de 3 questions :
1. Qu'est-ce qui a bien fonctionné ?
2. Qu'est-ce qui a posé problème ?
3. Que va-t-on améliorer (2 à 3 actions concrètes) ?

**Règle d'or** : La Review inspecte le produit, la Rétrospective inspecte les méthodes de travail.

---

### 2. Démonstration Live (Sprint Review)

**Scénario testé devant le PO :**
1. Afficher la liste des disciplines (Yoga, Musculation, Cardio).
2. Ajouter une discipline "Boxe" avec description.
3. Vérifier qu'elle apparaît dans la liste et en base MySQL.
4. Tenter d'ajouter "ab" (moins de 4 caractères) → message d'erreur affiché.

**Vérification DoD :**
- [x] Architecture MVC respectée.
- [x] Exceptions gérées (`mb_strlen < 4`).
- [x] Tests GET/POST fonctionnels.
- [x] Interface responsive (mobile 375px).

**Verdict PO :** US-01, US-02, US-03 validées. Sprint Goal atteint.

---

### 3. Feedbacks & Ajustements du Backlog

| Feedback utilisateur | Décision PO |
| :--- | :--- |
| *"Je veux pouvoir modifier une discipline."* | US-04 (Modifier) → priorité 1 du Sprint 2. |
| *"Je veux voir la science associée à la discipline."* | US-05 (Jointure SQL) → ajoutée au Sprint 2. |
| *"Le bouton 'Enregistrer' est trop petit sur mobile."* | Micro-tâche : agrandir la zone tactile (44x44px). |

---

### 4. Bilan de la Rétrospective

**Ce qui a bien fonctionné :**
- Découpage en micro-tâches (max 1h30) = visibilité parfaite.
- Entraide rapide lors du blocage MySQL au Daily.
- DoD claire = zéro débat sur la qualité.

**Ce qui a posé problème :**
- Perte de temps sur la configuration MySQL (port 3307, mot de passe).
- Tests de validation (`mb_strlen < 4`) effectués trop tardivement.

**Plan d'actions pour le Sprint 2 :**

| Action | Responsable | Mesure de réussite |
| :--- | :--- | :--- |
| 1. Documenter MySQL (port, mot de passe) dans un `README.md`. | Asaas | Zéro temps perdu sur la connexion. |
| 2. Tester les requêtes SQL via Postman **avant** le front-end. | Asaas | Controller validé avant l'interface HTML. |
| 3. Vérifier le responsive (375px) après chaque tâche CSS. | Asaas | Aucune retouche de dernière minute. |