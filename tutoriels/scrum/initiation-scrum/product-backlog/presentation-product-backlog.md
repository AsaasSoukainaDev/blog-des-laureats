---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Product Backlog & Estimation"
footer: "Encadrant : ES-Sarraj Fouad | Solicode Tanger"
---

# Product Backlog & Estimation

### Projet : Gestion des Disciplines (Salle de Sport)

- **Apprenante** : Asaas Soukayna
- **Encadrant** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# Plan de la présentation

1. Les notions clés (Backlog, Story Points, MoSCoW)
2. Le Product Backlog de notre projet
3. La priorisation MoSCoW (MVP)
4. Les contrats qualités (DoR et DoD)

---

# 1. Les notions clés

- **Product Backlog** : La liste ordonnée et vivante de toutes les fonctionnalités du projet.
- **Story Points** : Unité de mesure relative de l'effort (pas en heures !). On utilise la suite de Fibonacci : 1, 2, 3, 5, 8.
- **MoSCoW** : Méthode de priorisation (Must, Should, Could, Won't).
- **DoR (Definition of Ready)** : Les conditions pour qu'une story puisse commencer.
- **DoD (Definition of Done)** : Les conditions pour qu'une story soit considérée comme terminée.

---

# 2. Notre Product Backlog (Must Have)

**US-01 : Consulter la liste**
- *En tant qu'* Administrateur, *je veux* voir les disciplines *afin de* vérifier l'offre.
- **Critères :** Tri par ID, affichage libellé + description.
- **Estimation :** 2 Story Points.

**US-02 : Ajouter une discipline**
- *En tant qu'* Administrateur, *je veux* ajouter une discipline *afin de* développer l'offre.
- **Critères :** Validation libellé > 4 caractères, sauvegarde MySQL, message de succès.
- **Estimation :** 3 Story Points.

---

# 2. Notre Product Backlog (Must Have - Suite)

**US-03 : Associer à une science**
- *En tant qu'* Administrateur, *je veux* choisir la science *afin de* classifier la discipline.
- **Critères :** Menu déroulant des sciences, champ obligatoire.
- **Estimation :** 3 Story Points.

**US-04 : Modifier une discipline (Should Have)**
- *En tant qu'* Administrateur, *je veux* modifier une discipline *afin de* corriger les erreurs.
- **Estimation :** 3 Story Points.

---

# 3. Priorisation MoSCoW & MVP

| Priorité | Fonctionnalité | Statut |
| :--- | :--- | :--- |
| **Must Have** | US-01, US-02, US-03 (Lister, Ajouter, Classifier) | ✅ **MVP Sprint 1** |
| **Should Have** | US-04, US-05 (Modifier, Supprimer) | ⏳ Sprint 2 |
| **Could Have** | US-06 (Barre de recherche) | 💡 Optionnel |
| **Won't Have** | Authentification, Gestion Coachs, Upload images | ❌ Exclu |

**Notre MVP** se concentre sur les 3 premières User Stories pour livrer rapidement de la valeur.

---

# 4. Grilles Qualité

**✅ Definition of Ready (DoR)**
*Une US est prête quand :*
- Elle respecte le format "En tant que... je veux... afin de...".
- Ses critères d'acceptation sont testables.
- Elle est estimée (max 8 points).
- La table MySQL est prête.

**🏁 Definition of Done (DoD)**
*Une US est terminée quand :*
- Le code respecte l'architecture MVC (Controller → Service → DAO).
- Les exceptions sont gérées (ex: libellé < 4 caractères).
- Les tests API (GET/POST) fonctionnent.
- L'interface est responsive.

---

# Conclusion

- Le **Product Backlog** nous donne une vision claire de la route à suivre.
- L'estimation en **Story Points** permet de mesurer l'effort sans se bloquer sur des heures.
- La méthode **MoSCoW** nous a permis d'isoler le MVP (US-01, US-02, US-03) pour le Sprint 1.
- Les grilles **DoR et DoD** garantissent la qualité de notre code.

**Prêt à démarrer le Sprint 1 !**