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

1. Les notions clés (Vision, Personas, User Stories)
2. La Vision de notre projet
3. Les Personas
4. Les User Stories et critères d'acceptation
5. Le périmètre du MVP

---

# 1. Les notions clés

- **Vision Produit** : La boussole du projet (Pourquoi on le fait ?).
- **Personas** : Portraits fictifs des utilisateurs cibles pour guider les choix.
- **User Story** : Fonctionnalité vue par l'utilisateur. Format : *"En tant que... je veux... afin de..."*.
- **Critères d'acceptation** : Conditions mesurables pour valider la fin d'une story.
- **MVP** : Version minimale mais fonctionnelle du produit.

---

# 2. Notre Vision Produit

**Pour** les administrateurs de salle de sport, 
**Qui** ont besoin de gérer l'organisation des activités, 
**Le** système de gestion de salle de sport 
**Est un** outil web de gestion des disciplines, 
**Qui** permet de centraliser et d'organiser les cours simplement. 
**Contrairement à** Excel, 
**Notre produit** offre une base de données fiable accessible instantanément.

---

# 3. Les Personas

| Persona | Karim (Administrateur) | Sarah (Coach) |
| :--- | :--- | :--- |
| **Rôle** | Gérant de la salle | Coach sportive |
| **Objectif** | Ajouter et organiser les disciplines | Consulter les disciplines pour préparer ses séances |
| **Contrainte** | Manque de temps, veut une interface simple | Utilise son téléphone, besoin de responsive |

---

# 4. Les User Stories (1/2)

**US 1 : Consulter la liste**
- *En tant qu'* **Administrateur**, *je veux* **voir toutes les disciplines** *afin de* **vérifier l'offre**.
- **Critères :** Tri par ID, affichage libellé + description, message si vide.

**US 2 : Ajouter une discipline**
- *En tant qu'* **Administrateur**, *je veux* **ajouter une discipline** *afin de* **développer l'offre**.
- **Critères :** Validation libellé > 4 caractères, message de succès, sauvegarde MySQL.

---

# 4. Les User Stories (2/2)

**US 3 : Associer à une science**
- *En tant qu'* **Administrateur**, *je veux* **choisir la science** *afin de* **classifier la discipline**.
- **Critères :** Menu déroulant des sciences, champ obligatoire, enregistrement de `id_science`.

---

# 5. Périmètre du MVP

**✅ Dans le Sprint 1 (MVP) :**
- Affichage de la liste (GET)
- Ajout avec validation (POST)
- API JSON fonctionnelle
- Interface responsive (Tailwind)

**⏳ Reporté (Backlog) :**
- Modification / Suppression (PUT/DELETE)
- Gestion des Coachs et Séances
- Authentification
- Upload d'images

---

# Conclusion

- La **Vision** guide nos choix techniques.
- Les **Personas** nous rappellent pour qui on code.
- Les **User Stories** découpent le travail en tâches testables.
- Le **MVP** nous permet de livrer de la valeur rapidement.

**Prochaine étape : Développer le Sprint 1 !**