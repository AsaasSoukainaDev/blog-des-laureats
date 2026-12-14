# Comprendre la Revue de Sprint et la Rétrospective

## 1. Contexte & Objectif

Cette fiche explique comment clôturer un Sprint avec la **Sprint Review** (présenter le travail réalisé) et la **Sprint Retrospective** (améliorer la façon de travailler), à travers le projet **Gestion des disciplines d'une salle de sport**.

## 2. Notions essentielles

### 2.1 La Sprint Review

- C'est une réunion de fin de Sprint avec le **Product Owner (formateur)**.
- L'apprenant présente les fonctionnalités qui fonctionnent réellement dans l'application.
- Le Product Owner vérifie les critères de la **Definition of Done (DoD)** et donne une décision **Go / No-Go** pour la suite.
- Les retours reçus peuvent aider à mettre à jour le Product Backlog.

### 2.2 La Sprint Retrospective

- C'est un bilan personnel ou d'équipe réalisé après la Review.
- Elle permet d'améliorer l'organisation et la méthode de travail.
- On répond à trois questions :
  1. Qu'est-ce qui a bien fonctionné ?
  2. Qu'est-ce qui a posé problème ou pris trop de temps ?
  3. Quelle action concrète appliquer au prochain Sprint ?

**Différence :** la Sprint Review porte sur le produit ; la Sprint Retrospective porte sur la façon de travailler.

## 3. Exemple sur le projet Gestion des disciplines

- **Sprint Review :** démonstration en direct de la liste des disciplines et de l'ajout d'une nouvelle discipline, par exemple « Boxe ». Vérification de son affichage dans la liste et test d'un libellé trop court pour vérifier le message d'erreur. Le formateur vérifie les critères de validation et prononce le **Go** si tout est conforme ; sinon, il prononce le **No-Go**.
- **Sprint Retrospective :** les fonctionnalités principales ont été réalisées et le découpage en petites tâches a facilité le suivi. En revanche, la configuration de MySQL a pris du temps et les tests de validation ont été effectués tardivement.
- **Action d'amélioration pour le Sprint 2 :** tester chaque route API avec Postman dès qu'elle est développée, avant de commencer son intégration dans l'interface.

## 4. Glossaire

- **Sprint Review :** présentation du travail terminé devant le Product Owner.
- **Go / No-Go :** décision de valider ou non le résultat du Sprint pour poursuivre.
- **Sprint Retrospective :** bilan qui permet d'identifier une amélioration pour le Sprint suivant.
