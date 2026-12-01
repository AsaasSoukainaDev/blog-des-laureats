---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Product Backlog & Estimation"
footer: "Encadrant : ES-Sarraj Fouad | Solicode Tanger"
---

<!-- _class: lead -->
<img src="../../../../presentations/images/ofppt_logo.png" width="140" alt="Logo OFPPT">
<img src="../../../../presentations/images/solicode-logo.png" width="140" alt="Logo SoliCode">

# Atelier Product Backlog & Estimation

### Prioriser, estimer et préparer le MVP

**Projet :** Gestion des disciplines d'une salle de sport

- **Apprenante** : Asaas Soukayna
- **Encadrant** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# Plan de la présentation

1. Le Product Backlog
2. L'estimation en Story Points (Fibonacci)
3. La priorisation MoSCoW
4. Le MVP du Sprint 1
5. Les contrats qualité (DoR et DoD)

---

# 1. Le Product Backlog

- Liste ordonnée et vivante des besoins du produit.
- Gérée par le Product Owner.
- Priorisée selon la valeur métier.
- Évolue pendant tout le projet.

---

# 2. L'estimation en Story Points

**Les Story Points mesurent l'effort relatif (pas en heures).**

| Points | Effort relatif |
| :--- | :--- |
| 1 | Très simple |
| 2 | Simple |
| 3 | Moyen |
| 5 | Complexe |
| 8 | Très complexe |

*Échelle de Fibonacci : 1 · 2 · 3 · 5 · 8*

---

# 3. Priorisation MoSCoW

- **Must Have** : Indispensable (MVP).
- **Should Have** : Important, mais peut attendre.
- **Could Have** : Facultatif.
- **Won't Have** : Exclu de cette version.

*Le MVP est la première version utile et minimale.*

---

# 4. Notre Product Backlog (Tableau)

| ID | User Story | SP | Priorité |
| :--- | :--- | :--- | :--- |
| US-01 | Consulter la liste | 2 | Must |
| US-02 | Ajouter une discipline | 3 | Must |
| US-03 | Associer à une science | 3 | Must |
| US-04 | Modifier une discipline | 3 | Should |
| US-05 | Supprimer une discipline | 2 | Should |
| US-06 | Barre de recherche | 2 | Could |

---

# 5. Le MVP du Sprint 1

**Fonctionnalités incluses :**
- US-01 : Consulter la liste — 2 SP
- US-02 : Ajouter une discipline — 3 SP
- US-03 : Associer à une science — 3 SP

**Total : 8 Story Points.**

*Objectif : livrer une première version fonctionnelle du catalogue.*

---

# 6. Definition of Ready (DoR)

**Avant de commencer une US :**
- Format "En tant que... je veux... afin de..." respecté.
- Critères d'acceptation testables.
- Estimation validée par l'équipe (max 8 SP).
- Dépendances techniques (MySQL) prêtes.

---

# 7. Definition of Done (DoD)

**Pour terminer une US :**
- Code respectant l'architecture MVC (Controller → Service → DAO).
- Exceptions métier gérées (ex: libellé < 4 caractères).
- Tests API (GET/POST) fonctionnels.
- Interface responsive.

---

# 8. DoR ≠ DoD

| DoR | DoD |
| :--- | :--- |
| Avant le Sprint | Pendant et à la fin du travail |
| La story est prête | La story est terminée |
| Peut-on commencer ? | Est-ce vraiment fini ? |

---

# Conclusion

- Le **Product Backlog** organise le travail par valeur.
- Les **Story Points** mesurent l'effort sans se bloquer sur les heures.
- **MoSCoW** isole le MVP (8 SP) pour le Sprint 1.
- **DoR et DoD** garantissent la qualité.

**Prêt à démarrer le Sprint 1 !**