---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Vision Produit & Besoins"
footer: "Encadrant : ES-Sarraj Fouad | Solicode Tanger"
---

<!-- _class: lead -->
# Projet Technique : Gestion des disciplines d'une salle de sport

### Gestion des disciplines d'une salle de sport

- **Apprenante** : Asaas Soukayna
- **Encadrant** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# 1. Explication des concepts

- **POV (Point of View)** : décrit un utilisateur, son problème, son besoin et la raison de ce besoin.
- **Product Goal** : présente l'objectif principal du produit et la valeur qu'il apporte.
- **User Story** : exprime une fonctionnalité du point de vue de l'utilisateur. Une User Story de qualité respecte les critères **INVEST** :
	- **I — Independent** : indépendante des autres User Stories.
	- **N — Negotiable** : peut être discutée et adaptée.
	- **V — Valuable** : apporte une valeur à l'utilisateur.
	- **E — Estimable** : peut être estimée par l'équipe.
	- **S — Small** : assez limitée pour être réalisée.
	- **T — Testable** : peut être vérifiée à l'aide de critères d'acceptation.

---

# Format d'une User Story

> **En tant que** [utilisateur], **je veux** [fonctionnalité], **afin de** [bénéfice].

Cette formulation précise qui utilisera la fonctionnalité, ce que cette personne souhaite faire et le bénéfice attendu.

---

# 2. Application au projet technique

## A. POV

Les administrateurs d'une salle de sport ont besoin d'un outil simple pour organiser les activités et gérer les disciplines. Une application web centralisant ces informations leur permet de garder un catalogue fiable et facilement accessible, contrairement à une gestion sur Excel.

---

# B. Product Goal

Créer une application web qui aide les administrateurs à gérer et organiser les disciplines sportives, et à centraliser les informations du catalogue dans une base de données fiable.

---

# C. User Stories

## US01 — Consulter la liste des disciplines

**User Story :** En tant qu'administrateur, je veux consulter toutes les disciplines afin de vérifier l'offre de la salle.

**Critères d'acceptation :**
1. La liste affiche les disciplines dans l'ordre croissant des identifiants.
2. Chaque discipline présente son libellé et sa description.
3. Un message s'affiche si aucune discipline n'est trouvée.

---

# C. User Stories — suite (1/2)

## US02 — Ajouter une discipline

**User Story :** En tant qu'administrateur, je veux ajouter une discipline afin de développer l'offre de la salle.

**Critères d'acceptation :**
1. Le libellé doit contenir plus de quatre caractères.
2. La discipline est enregistrée dans la base de données MySQL.
3. Un message de confirmation s'affiche après l'ajout.

---

# C. User Stories — suite (2/2)

## US03 — Associer une discipline à une science

**User Story :** En tant qu'administrateur, je veux choisir la science associée à une discipline afin de mieux organiser le catalogue.

**Critères d'acceptation :**
1. Le formulaire propose une liste déroulante des sciences disponibles.
2. Le champ `id_science` est obligatoire.
3. L'association sélectionnée est enregistrée avec la discipline.

---

# D. Personas

| Persona | Karim — Administrateur | Sarah — Coach |
|---|---|---|
| **Rôle** | Gérant de la salle | Coach sportive |
| **Objectif** | Ajouter et organiser les disciplines | Consulter les disciplines pour préparer ses séances |
| **Contrainte** | Manque de temps; souhaite une interface simple | Utilise son téléphone; a besoin d'une interface responsive |

---

# E. Périmètre du MVP

**Inclus dans le Sprint 1 :**
- Consulter la liste des disciplines (GET).
- Ajouter une discipline avec validation (POST).
- Utiliser une API JSON fonctionnelle.
- Disposer d'une interface responsive avec Tailwind CSS.

**Reporté au backlog :**
- Modifier ou supprimer une discipline (PUT/DELETE).
- Gérer les coachs et les séances.
- Ajouter l'authentification.
- Ajouter l'envoi d'images.

---

# Conclusion

- Le **POV** met en évidence le besoin des administrateurs de salle de sport.
- Le **Product Goal** fixe le cap : centraliser et organiser le catalogue des disciplines.
- Les **User Stories** précisent les fonctionnalités à réaliser et leurs critères d'acceptation.
- Le **MVP** livre d'abord la consultation et l'ajout des disciplines.