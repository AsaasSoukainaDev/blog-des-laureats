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
<img src="../../../../presentations/images/solicode-logo.png" width="140" alt="Logo SoliCode">

# Comprendre Agile and Scrum

### Application à une plateforme de streaming — Films

- **Apprenante** : Asaas soukayna
- **Encadrante** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 1 décembre 2026

---

# Plan de la présentation

1. Méthodes en cascade et approche Agile
2. Valeurs fondamentales et piliers de Scrum
3. Rôles et responsabilités de l’équipe Scrum
4. Événements et activités du Sprint
5. Application concrète à la gestion d’une salle de sport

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

# Notre projet : gestion d'une salle de sport

**Objectif :** gérer les disciplines et les séances de la salle.

Trois tables principales :

- **Discipline** — entité principale (Yoga, Musculation, etc.)
- **Science** — classification de la discipline
- **Séance** — planification des cours avec un coach

---

# Premier Sprint : objectif

**Objectif du Sprint**

Permettre à l'administrateur de consulter et d'ajouter des disciplines.

**Travail sélectionné**

- Afficher la liste des disciplines existantes
- Ajouter une nouvelle discipline via un formulaire
- Valider les données (libellé > 4 caractères)
- Afficher la science associée à chaque discipline

---

# Le Sprint en pratique

| Événement | Exemple dans notre projet |
|---|---|
| Planning | Choisir la gestion des disciplines |
| Daily | Suivre l'avancement du CRUD |
| Review | Présenter l'ajout et l'affichage |
| Retrospective | Définir des améliorations pour les séances |

Sprint : une semaine dans cet exemple.

---

# Incrément et Definition of Done

**Incrément :** module de gestion des disciplines fonctionnel.

**DoD — terminé lorsque :**

- La liste des disciplines s'affiche sans erreur
- L'ajout d'une discipline fonctionne et s'enregistre en base
- Les erreurs de validation sont affichées clairement
- L'interface est utilisable sur mobile
- Les vérifications de l'équipe sont réussies

---

# Conclusion

- Agile favorise l'adaptation
- Scrum organise le travail en Sprints
- Chaque Sprint produit un incrément
- Les retours améliorent le produit

**Notre premier résultat : un module de gestion des disciplines fonctionnel.**