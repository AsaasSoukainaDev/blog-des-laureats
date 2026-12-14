# Découvrir le Product Backlog : Epics, Story Points et MoSCoW

**Projet :** Gestion des disciplines d'une salle de sport  
**Apprenante :** Asaas Soukayna  
**Encadrant :** ES-Sarraj Fouad  
**Établissement :** Solicode Tanger  
**Date :** 1 décembre 2026

## 1. Les notions fondamentales

- **Epic :** grand thème qui regroupe plusieurs User Stories liées à un même objectif.
- **Product Backlog :** liste ordonnée et évolutive des besoins du produit, classés selon leur valeur métier.
- **Story Points :** estimation de l'effort relatif d'une User Story. Ils ne représentent pas des heures ou des jours. L'échelle utilisée est : **1, 2, 3, 5, 8**.
- **MoSCoW :** méthode de priorisation qui distingue les fonctionnalités indispensables (**Must**), importantes (**Should**), facultatives (**Could**) et non prévues dans la version actuelle (**Won't**).

## 2. Epic du projet

**Epic 1 : Gestion du catalogue des disciplines**

**Objectif :** permettre à l'administrateur de consulter et de gérer les disciplines proposées par la salle de sport.

Cet Epic regroupe les quatre User Stories suivantes :

| ID | User Story | Critères d'acceptation essentiels | Story Points | MoSCoW |
|---|---|---|---:|---|
| US-01 | En tant qu'administrateur, je veux consulter la liste des disciplines afin de voir l'offre de la salle. | Afficher l'identifiant, le libellé et la description. Afficher un message si la liste est vide. | 2 | Must Have |
| US-02 | En tant qu'administrateur, je veux ajouter une discipline afin de développer l'offre de la salle. | Saisir le libellé et la description. Vérifier que le libellé contient au moins 4 caractères. Enregistrer la discipline dans MySQL. | 3 | Must Have |
| US-03 | En tant qu'administrateur, je veux associer une discipline à une science afin de la classer correctement. | Afficher les sciences existantes, rendre `id_science` obligatoire et enregistrer l'association. | 3 | Must Have |
| US-04 | En tant qu'administrateur, je veux modifier une discipline afin de mettre à jour ses informations. | Afficher les données existantes, valider le libellé et enregistrer les modifications. | 3 | Should Have |

## 3. Estimation et priorisation

Les User Stories sont ordonnées selon leur priorité métier. Les estimations sont relatives et servent à comparer les efforts.

| Ordre | User Story | Estimation | Priorité |
|---:|---|---:|---|
| 1 | US-01 : Consulter les disciplines | 2 SP | Must Have |
| 2 | US-02 : Ajouter une discipline | 3 SP | Must Have |
| 3 | US-03 : Associer une discipline à une science | 3 SP | Must Have |
| 4 | US-04 : Modifier une discipline | 3 SP | Should Have |
| | **Total** | **11 SP** | |

Pour les évolutions futures :
- **Could Have :** ajouter une barre de recherche.
- **Won't Have dans cette version :** intégrer l'authentification ou la gestion des séances et des coachs.

## 4. MVP du Sprint 1

Le MVP contient les trois User Stories indispensables (**Must Have**) :

- US-01 : Consulter les disciplines — 2 SP.
- US-02 : Ajouter une discipline — 3 SP.
- US-03 : Associer une discipline à une science — 3 SP.

**Total : 8 Story Points.**

**Objectif :** livrer une première version permettant à l'administrateur de consulter le catalogue, d'ajouter des disciplines et de les classer.

## Conclusion

L'Epic regroupe les User Stories liées à la gestion du catalogue. Le Product Backlog les organise par valeur métier, les Story Points estiment leur effort et MoSCoW définit les priorités. Les trois fonctionnalités Must Have constituent le MVP proposé pour le Sprint 1, estimé à 8 Story Points.
