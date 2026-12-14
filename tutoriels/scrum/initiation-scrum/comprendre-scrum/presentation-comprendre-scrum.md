---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Initiation Scrum"
footer: "Encadrant : ES-Sarraj Fouad | Solicode Tanger"
---

<!-- _class: lead -->
<img src="../../../../presentations/images/ofppt_logo.png" width="140" alt="Logo OFPPT">
<img src="../../../../presentations/images/logo_solicode.png" width="140" alt="Logo SoliCode">

# Comprendre Agile and Scrum

### Application à une plateforme de gestion — Salle de Sport

- **Apprenante** : Asaas Soukayna
- **Encadrante** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# Plan

1. Cascade et Agile
2. Valeurs et piliers
3. Les rôles Scrum
4. Les événements Scrum
5. Application au projet de salle de sport

---

# Cascade : une progression en étapes

- Analyse et besoins
- Conception et développement
- Tests puis livraison

**Limite :** les retours arrivent souvent tard.

---

# Agile : avancer par cycles courts

- Construire une partie du produit
- Présenter le résultat régulièrement
- Adapter les priorités avec les retours

**Objectif :** créer de la valeur progressivement.

---

# Les 4 valeurs Agile

- Individus et interactions
- Logiciel opérationnel
- Collaboration avec le client
- Adaptation au changement

Les éléments de droite gardent aussi leur valeur.

---

# Les 3 piliers de Scrum

| Pilier | Idée clé |
|---|---|
| Transparence | Rendre le travail visible |
| Inspection | Vérifier régulièrement |
| Adaptation | Ajuster selon les résultats |

---

# Les 3 responsabilités Scrum

**Product Owner**
- Maximise la valeur
- Ordonne le Product Backlog

**Scrum Master**
- Aide à appliquer Scrum
- Favorise l'efficacité de l'équipe

**Développeurs**
- Créent l'incrément
- Organisent le travail technique

---

# Les 5 événements Scrum

1. **Sprint** — période de travail
2. **Sprint Planning** — préparer le Sprint
3. **Daily Scrum** — inspecter l'avancement
4. **Sprint Review** — examiner le résultat
5. **Sprint Retrospective** — améliorer l'équipe

Le Sprint contient les quatre autres événements.

---

# Notre projet : gestion de salle de sport

**Objectif :** gérer les disciplines et les sciences.

Deux tables principales :

- **Discipline** — entité principale (Yoga, Musculation...)
- **Science** — classification de la discipline

---

# Premier Sprint : objectif

**Objectif du Sprint**

Permettre à l'administrateur de consulter et d'ajouter des disciplines avec validation.

**Travail sélectionné**

- Afficher la liste des disciplines
- Ajouter une discipline avec validation (libellé > 4 caractères)
- Afficher la science associée à chaque discipline (jointure SQL)

---

# Le Sprint en pratique

| Événement | Exemple dans notre projet |
|---|---|
| Planning | Choisir la gestion des disciplines |
| Daily | Suivre l'avancement (blocage MySQL) |
| Review | Présenter la liste et l'ajout |
| Retrospective | Définir des améliorations (mode sombre, filtres) |

Sprint : une semaine dans cet exemple.

---

# Incrément et Definition of Done

**Incrément :** liste des disciplines fonctionnelle avec ajout validé.

**DoD — terminé lorsque :**

- La liste des disciplines s'affiche sans erreur
- L'association Discipline-Science est affichée correctement (jointure SQL)
- L'interface est responsive (mobile 375px)
- Les tests API GET/POST sont réussis

---

# Conclusion

- Agile favorise l'adaptation
- Scrum organise le travail en Sprints
- Chaque Sprint produit un incrément
- Les retours améliorent le produit

**Notre premier résultat : un module de gestion des disciplines fonctionnel.**