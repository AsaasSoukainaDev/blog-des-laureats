---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Vision Produit & Besoins"
footer: "Encadrant : ES-Sarraj Fouad | Solicode Tanger"
---

<!-- _class: lead -->
<img src="../../../../presentations/images/ofppt_logo.png" width="140" alt="Logo OFPPT">
<img src="../../../../presentations/images/solicode-logo.png" width="140" alt="Logo SoliCode">

# Atelier Vision Produit & Besoins

### Comprendre les utilisateurs avant de développer

**Projet :** Gestion des disciplines d'une salle de sport

- **Apprenante** : Asaas Soukayna
- **Encadrant** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# Plan de la présentation

1. Présentation du projet
2. La Vision Produit
3. Les Personas cibles
4. Les User Stories et critères d'acceptation
5. Le périmètre du MVP et les évolutions

---

# 1. Présentation du projet

**Nom du projet :** Gestion des Disciplines (Salle de Sport)
**Type :** Application web (MVC / MySQL)

**Objectif :** Permettre aux administrateurs de gérer le catalogue des disciplines sportives.

**Entités principales :**
- **Discipline** : l'activité sportive (Yoga, Musculation...).
- **Science** : la classification de la discipline.
- *(À venir : Séance, Coach)*

---

# 2. Notre Vision Produit

**Découvrir et organiser facilement les activités sportives grâce à un catalogue simple, fiable et accessible.**

**Valeur apportée :**
- **Administrateur :** organiser et mettre à jour le catalogue.
- **Coach :** consulter les disciplines disponibles.

---

# 3. Les Personas

| Persona | Karim (Administrateur) | Sarah (Coach) |
| :--- | :--- | :--- |
| **Rôle** | Gérant de la salle | Coach sportive |
| **Objectif** | Ajouter et organiser les disciplines | Consulter les disciplines |
| **Contrainte** | Manque de temps, veut une interface simple | Utilise son téléphone, besoin de responsive |

---

# 4. User Story : définition

Une fonctionnalité exprimée du point de vue utilisateur.

**Structure :**
> *En tant que [utilisateur], je veux [action], afin de [bénéfice].*

**Exemple :**
> En tant qu'**Administrateur**, je veux **ajouter une discipline** afin de **développer l'offre**.

Un critère d'acceptation doit être concret et testable.

---

# 4. User Stories — Administrateur (1/2)

**US01 — Consulter la liste**
- *En tant qu'* **Administrateur**, *je veux* **voir toutes les disciplines** *afin de* **vérifier l'offre**.
- **Critères :** Tri par ID, affichage libellé + description.

**US02 — Ajouter une discipline**
- *En tant qu'* **Administrateur**, *je veux* **ajouter une discipline** *afin de* **développer l'offre**.
- **Critères :** Validation libellé > 4 caractères, message de succès, sauvegarde MySQL.

---

# 4. User Stories — Administrateur (2/2)

**US03 — Associer à une science**
- *En tant qu'* **Administrateur**, *je veux* **choisir la science** *afin de* **classifier la discipline**.
- **Critères :** Menu déroulant des sciences, champ obligatoire, enregistrement de `id_science`.

---

# 5. Critères d'acceptation (Exemple)

**User Story : Ajouter une discipline**

Pour être validée, cette fonctionnalité doit respecter :
1. Le libellé doit contenir au moins 4 caractères.
2. La discipline doit être sauvegardée dans MySQL.
3. Un message de succès doit s'afficher à l'utilisateur.

*Un critère doit être concret et testable.*

---

# 6. MVP — Première version

**✅ Inclus dans le Sprint 1 (MVP) :**
- Affichage de la liste (GET)
- Ajout avec validation (POST)
- API JSON fonctionnelle
- Interface responsive (Tailwind)

**Objectif :** fournir une première version utile et testable.

---

# 7. Évolutions futures

**⏳ Reporté aux versions suivantes :**
- Modification / Suppression (PUT/DELETE)
- Gestion des Coachs et Séances
- Authentification (Login/Mot de passe)
- Upload d'images pour illustrer les disciplines

*Ces fonctions ne sont pas nécessaires pour valider le MVP.*

---

# Conclusion

- La **Vision** guide nos choix techniques.
- Les **Personas** nous rappellent pour qui on code.
- Les **User Stories** découpent le travail en tâches testables.
- Le **MVP** nous permet de livrer de la valeur rapidement.

**Prochaine étape : Développer le Sprint 1 !**