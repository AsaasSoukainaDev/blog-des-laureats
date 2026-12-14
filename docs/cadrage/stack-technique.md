# Stack technique du projet

Cette stack réunit les technologies utilisées pour développer le **Blog des Lauréats** et présente la contribution de chacune au projet.

## Technologies et rôles

- **PHP 8.5 et Laravel 13 — Backend :** Laravel reçoit les requêtes, applique les règles métier, traite les données et renvoie les pages HTML ou les réponses JSON.
- **MySQL 8.0 — Base de données :** MySQL conserve les articles, les catégories, les tags et les comptes utilisateurs, tout en maintenant la cohérence des relations entre ces données.
- **Tailwind CSS v4 et Preline UI — Interface :** Tailwind sert à construire la mise en page responsive. Preline UI complète cet outil avec des composants prêts à l'emploi, comme les menus, les cartes, les formulaires et les modales.
- **Alpine.js — Interactivité :** Cette bibliothèque JavaScript gère les interactions légères des pages, notamment les menus déroulants, les filtres, les modales et la recherche dynamique, sans rechargement complet.
- **Sécurité Laravel et Sanctum — Protection et accès :** Laravel prend en charge la validation et la protection des formulaires, tandis que Sanctum gère l'authentification et les jetons d'API.
- **PHPUnit — Tests automatisés :** PHPUnit vérifie le fonctionnement des fonctionnalités et aide à repérer les erreurs introduites lors des modifications du code.
- **Git — Gestion des versions :** Git conserve l'historique du code, permet de suivre les changements et facilite le travail avec des branches.