# Rétrospective de Sprint 0 : Cadrage, Conception et Préparation Technique

## 1. Fiche d'identification de la cérémonie

- **Projet :** Blog des Lauréats.
- **Sprint évalué :** Sprint 0 — Cadrage, conception et préparation technique.
- **Date :** à compléter.
- **Participants :** apprenante et formateur, selon l'organisation de la rétrospective.
- **Objectif :** identifier les réussites, les difficultés et les améliorations à appliquer au Sprint 1.

## 2. Bilan réflexif

### Ce qui a bien fonctionné

- La Vision Produit, la Carte d'Empathie, les Personas et le Product Backlog ont permis de clarifier les utilisateurs et les besoins du Blog.
- Le User Flow et l'UI Kit ont servi de base à la conception de la page d'accueil.
- Une maquette HTML a été préparée avec Tailwind CSS et Alpine.js : navigation, Hero, recherche, filtres, cartes, état vide et modale.
- Laravel 13.47.0 a été installé avec PHP 8.5.12.
- Les deux bases MySQL ont été créées et les migrations de départ ont réussi sur les deux environnements.
- La page `/hello` fonctionne et les tests Unit/Feature ainsi que `HelloWorldTest` ont été exécutés avec succès selon les vérifications réalisées.

### Ce qui a ralenti ou posé problème

- L'installation de Laravel a nécessité l'activation de plusieurs extensions PHP : OpenSSL, ZIP, Fileinfo et cURL.
- La première exécution des tests Feature a échoué à cause de l'absence de `APP_KEY` dans l'environnement de test.
- La configuration de PHPUnit Test Explorer a demandé d'adapter les chemins à l'environnement réel : `C:\php1\php.exe` et le dossier `src/`.
- Les messages de timeout Xdebug sur le port 9003 ont rendu les sorties du terminal moins lisibles, même s'ils n'étaient pas la cause des échecs.
- La maquette doit être vérifiée systématiquement sur plusieurs tailles d'écran avant sa validation finale.

### Ce que nous avons appris

- Vérifier les extensions PHP et le fichier `php.ini` avant d'installer les dépendances avec Composer.
- Distinguer les configurations `.env` et `.env.testing` et utiliser une base différente pour les tests.
- Vérifier la présence d'une `APP_KEY` dans chaque environnement Laravel.
- Utiliser les migrations et `migrate:status` pour contrôler la structure des bases.
- Distinguer un test unitaire d'un test Feature qui simule une requête HTTP.
- Adapter la configuration des outils à la structure réelle du dépôt et vérifier les tests depuis le terminal et VS Code.

## 3. Plan d'actions pour le Sprint 1

- **Action 1 — Préparer et documenter l'environnement :** ajouter au README les versions PHP/Laravel, les extensions requises, les étapes de configuration MySQL et les commandes de démarrage. **Mesure :** une installation locale peut être reproduite en suivant le README, sans exposer de secrets.
- **Action 2 — Automatiser les vérifications :** ajouter un test Feature pour chaque nouvelle route ou fonctionnalité importante et exécuter `php artisan test` après chaque changement significatif. **Mesure :** tous les tests passent avant chaque revue de Sprint.
- **Action 3 — Tester l'interface sur plusieurs écrans :** vérifier chaque écran à 375 px et sur ordinateur, notamment le menu, la recherche, les filtres et les modales. **Mesure :** aucun débordement horizontal et toutes les actions principales restent utilisables.
- **Action 4 — Sécuriser les fichiers du projet :** vérifier que `.env` et `.env.testing` ne sont pas suivis par Git et ne contiennent aucun secret dans les fichiers versionnés. **Mesure :** aucun identifiant ni clé privée dans les commits.

## 4. Règles de travail pour le Sprint 1

- Exécuter `php artisan test` avant de présenter une fonctionnalité.
- Vérifier le parcours utilisateur et les critères d'acceptation avant de commencer le développement.
- Documenter les problèmes techniques et leur solution dans le README lorsque cela peut aider à reproduire l'environnement.
- Faire une vérification responsive avant chaque démonstration.
- Commiter régulièrement des changements cohérents et ne jamais versionner les secrets.

## 5. Conclusion

Le Sprint 0 a permis de poser les bases fonctionnelles, visuelles et techniques du Blog des Lauréats. Les principales difficultés ont concerné la configuration de PHP, Laravel et de l'environnement de test. Pour le Sprint 1, les priorités seront de mieux documenter l'environnement, de tester chaque fonctionnalité et de vérifier régulièrement l'interface sur mobile et ordinateur.
