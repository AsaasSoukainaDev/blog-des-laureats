# Comprendre le Product Backlog : Epics, Story Points et MoSCoW

**Projet :** Gestion des disciplines d'une salle de sport  
**Apprenante :** Asaas Soukayna  
**Encadrant :** ES-Sarraj Fouad  
**Établissement :** Solicode Tanger  
**Date :** 1 décembre 2026

## 1. Concepts essentiels

- **Epic :** thème de grande ampleur qui rassemble plusieurs User Stories autour d'un objectif commun.
- **Product Backlog :** liste évolutive et ordonnée des besoins du produit, priorisés selon leur valeur métier.
- **Story Points :** mesure relative de l'effort nécessaire pour réaliser une User Story. Ils ne correspondent pas à une durée en heures ou en jours. L'échelle retenue est **1, 2, 3, 5 et 8**.
- **MoSCoW :** méthode permettant de classer les fonctionnalités selon leur priorité :
	- **Must Have :** indispensable pour la version visée.
	- **Should Have :** important, mais pouvant être réalisé plus tard.
	- **Could Have :** souhaitable si le temps et les ressources le permettent.
	- **Won't Have :** exclu de la version actuelle.

## 2. Epic : gestion du catalogue des disciplines

**Objectif :** donner à l'administrateur les moyens de consulter et de gérer les disciplines proposées par la salle de sport.

L'Epic est décliné en quatre User Stories :

| ID | User Story | Critères d'acceptation essentiels | Story Points | MoSCoW |
|---|---|---|---:|---|
| US-01 | En tant qu'administrateur, je veux consulter la liste des disciplines afin de voir l'offre de la salle. | Afficher l'identifiant, le libellé et la description. Afficher un message si la liste est vide. | 2 | Must Have |
| US-02 | En tant qu'administrateur, je veux ajouter une discipline afin de développer l'offre de la salle. | Saisir le libellé et la description. Vérifier que le libellé contient au moins 4 caractères. Enregistrer la discipline dans MySQL. | 3 | Must Have |
| US-03 | En tant qu'administrateur, je veux associer une discipline à une science afin de la classer correctement. | Afficher les sciences existantes, rendre `id_science` obligatoire et enregistrer l'association. | 3 | Must Have |
| US-04 | En tant qu'administrateur, je veux modifier une discipline afin de mettre à jour ses informations. | Afficher les données existantes, valider le libellé et enregistrer les modifications. | 3 | Should Have |

## 3. Ordre de priorité et estimation

Les User Stories sont classées selon leur valeur métier. Les Story Points permettent de comparer l'effort relatif associé à chacune.

| Ordre | User Story | Estimation | Priorité |
|---:|---|---:|---|
| 1 | US-01 : Consulter les disciplines | 2 SP | Must Have |
| 2 | US-02 : Ajouter une discipline | 3 SP | Must Have |
| 3 | US-03 : Associer une discipline à une science | 3 SP | Must Have |
| 4 | US-04 : Modifier une discipline | 3 SP | Should Have |
| | **Total** | **11 SP** | |

**Évolutions envisagées :**
- **Could Have :** proposer une barre de recherche.
- **Won't Have dans cette version :** ajouter l'authentification ou la gestion des séances et des coachs.

## 4. MVP du Sprint 1

Le MVP du premier Sprint comprend les trois User Stories considérées comme indispensables (**Must Have**) :

- US-01 : Consulter les disciplines — 2 SP.
- US-02 : Ajouter une discipline — 3 SP.
- US-03 : Associer une discipline à une science — 3 SP.

**Total : 8 Story Points.**

**Objectif du MVP :** fournir une première version dans laquelle l'administrateur peut consulter le catalogue, ajouter des disciplines et les associer à une science.

## Conclusion

L'Epic rassemble les besoins liés au catalogue des disciplines. Le Product Backlog les ordonne par valeur métier, les Story Points évaluent leur effort relatif et MoSCoW précise leur priorité. Les trois User Stories **Must Have** forment le MVP proposé pour le Sprint 1, estimé à **8 Story Points**.
