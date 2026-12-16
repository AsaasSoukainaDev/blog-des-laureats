# Procès-Verbal de Sprint Review 0 : Cadrage et Maquette

## 1. Fiche d'identification de la séance

- **Projet :** Blog des Lauréats.
- **Sprint évalué :** Sprint 0 — Cadrage, conception et préparation technique.
- **Date et modalité :** À compléter pendant la revue.
- **Participants :** Apprenante et formateur (Product Owner) — à confirmer.
- **Sprint Goal :** préparer le projet, clarifier les besoins, concevoir la page d'accueil et mettre en place le socle Laravel/MySQL.

## 2. Démonstration de la maquette

Présenter `docs/conception/maquettes/index.html` et vérifier les scénarios suivants dans le navigateur :

- **Scénario 1 — Navigation et Hero :** vérifier le logo, les liens, la proposition de valeur et les boutons d'action.
- **Scénario 2 — Filtres :** sélectionner une catégorie puis revenir à « Tous » sans recharger la page.
- **Scénario 3 — Recherche :** saisir un mot-clé et vérifier que les cartes correspondantes restent affichées.
- **Scénario 4 — Lecture rapide :** ouvrir une carte, vérifier que la modale affiche le bon article, puis la fermer.
- **Scénario 5 — État vide :** saisir un terme sans résultat et vérifier l'affichage du message et du bouton de réinitialisation.
- **Scénario 6 — Mobile :** tester le menu et l'affichage à 375 px ; vérifier l'absence de débordement horizontal.

**Observation à consigner par le Product Owner :** remarques sur la navigation, la lisibilité, les filtres, la modale et l'expérience mobile.

## 3. Audit des livrables et de la Definition of Done

### Cadrage et analyse

Présenter les documents suivants et faire confirmer leur cohérence :

- `note-cadrage.md` et `stack-technique.md` (vérifier leurs chemins exacts dans le dépôt).
- `docs/produit/vision-produit.md`.
- `docs/analyse/empathie.md` et `docs/analyse/personas.md`.
- `scrum/product-backlog.md`.

### Conception

- `docs/conception/user-flow.md` : parcours du visiteur, du lecteur et de l'auteur.
- `docs/conception/ui-kit.md` : couleurs, typographie et composants.
- `docs/conception/maquettes/index.html` : prototype de la page d'accueil.

### Socle technique

- **PHP :** 8.5.12.
- **Laravel :** 13.47.0.
- **Bases MySQL :** `blog_laureats` et `blog_laureats_test`.
- Les migrations de départ (`users`, `cache`, `jobs`) ont été exécutées avec succès sur les deux bases ; les commandes `migrate:status` ont affiché `Ran`.
- La route `/hello`, son contrôleur et sa vue Blade ont été créés et affichent les versions PHP et Laravel.
- Les tests Unit et Feature de base ont réussi (2 tests, 2 assertions) avant l'ajout de `HelloWorldTest`.
- `HelloWorldTest` a ensuite été exécuté avec succès depuis le Test Explorer de VS Code, selon la vérification réalisée.

**Démonstration technique à refaire pendant la revue :**

```powershell
# Depuis src/
php artisan serve
php artisan test
```

Ouvrir `http://127.0.0.1:8000/hello` et consigner le résultat final de toute la suite de tests.

## 4. Retours du Product Owner

- **Livrables acceptés :** à compléter pendant la séance.
- **Corrections demandées :** à compléter.
- **Remarques sur la maquette :** à compléter.
- **Remarques sur le socle technique :** à compléter.

## 5. Décision de la Sprint Review 0

- **Décision proposée avant la revue : GO**, sous réserve de réussir la démonstration de la maquette sur ordinateur et mobile et de confirmer les livrables avec le Product Owner.
- **Décision officielle du Product Owner :** à renseigner après la revue — **GO / NO-GO**.
- **Conditions ou corrections avant le Sprint 1 :** à renseigner selon les retours du Product Owner.
- **Validation du Product Owner :** nom, date et accord à compléter.

Un GO ne doit être confirmé que si les critères de validation sont acceptés. Si un élément bloquant échoue, noter NO-GO et décrire la correction attendue.
