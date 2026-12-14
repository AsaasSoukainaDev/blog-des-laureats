# Comprendre l'approche Agile et le cadre Scrum

## 1. Objectif de l'atelier

Cet atelier présente les différences entre la gestion de projet en cascade et l'approche Agile, puis explique comment Scrum aide une équipe à organiser son travail. Les exemples s'appuient sur une application de gestion pour une salle de sport.

Le modèle de données de l'exemple comprend uniquement les deux entités principales :

- **Science** : classification des disciplines.
- **Discipline** : entité centrale du projet.

Les séances et les coachs ne font pas partie de cet exemple et seront abordés ultérieurement.

## 2. Approches Cascade et Agile

### 2.1. Approche Cascade (cycle en V)

Avec l'approche Cascade, le projet progresse à travers des étapes successives : analyse, conception, développement, tests, puis livraison. En général, une étape est achevée avant le début de la suivante.

**Avantages :**
- Les étapes et les documents sont définis et planifiés à l'avance.
- Le déroulement est simple à suivre lorsque les besoins changent peu.

**Limites :**
- Les changements tardifs peuvent être coûteux.
- L'utilisateur découvre souvent le produit complet tard dans le projet.
- Une mauvaise compréhension initiale peut affecter les étapes suivantes.

### 2.2. Approche Agile

L'approche Agile organise le travail en cycles courts. À chaque cycle, l'équipe réalise une partie du produit, la présente, recueille des retours et ajuste le travail à venir.

**Avantages :**
- Le produit devient visible progressivement.
- Les retours aident à mieux répondre aux besoins.
- Les priorités peuvent évoluer avec le contexte.

### 2.3. Différences essentielles

| Cascade | Agile |
|---|---|
| Planification détaillée dès le départ | Planification révisée régulièrement |
| Étapes successives | Cycles courts et itératifs |
| Validation souvent tardive | Retours fréquents |
| Changements plus difficiles à intégrer | Changements évalués et pris en compte |

Agile ne veut pas dire travailler sans plan : l'équipe conserve un objectif, tout en adaptant la manière de l'atteindre.

## 3. Les quatre valeurs du Manifeste Agile

Les valeurs Agile décrivent les éléments que l'équipe privilégie. Les éléments de droite restent importants, mais ceux de gauche sont mis en avant.

- **Les individus et leurs interactions plutôt que les processus et les outils :** la communication et la collaboration entre les personnes sont essentielles.
- **Un logiciel opérationnel plutôt qu'une documentation exhaustive :** un résultat fonctionnel est prioritaire, avec une documentation qui reste utile.
- **La collaboration avec le client plutôt que la négociation contractuelle :** des échanges réguliers permettent de vérifier que le produit répond au besoin.
- **L'adaptation au changement plutôt que le suivi d'un plan :** l'équipe peut revoir ses priorités lorsque de nouvelles informations apparaissent.

**Exemple :** si l'administrateur souhaite voir la science associée à chaque discipline, l'équipe peut ajuster les priorités du Sprint suivant.

## 4. Les trois piliers empiriques de Scrum

Scrum s'appuie sur l'expérience, l'observation et l'adaptation. Ses trois piliers sont les suivants :

| Pilier | Signification | Exemple dans le projet |
|---|---|---|
| **Transparence** | Le travail et son état sont compréhensibles par tous. | L'équipe peut consulter le Product Backlog et suivre l'avancement des fonctionnalités. |
| **Inspection** | Le produit et la manière de travailler sont examinés régulièrement. | Lors de la Sprint Review, l'équipe présente la liste des disciplines et recueille les retours. |
| **Adaptation** | Le travail est ajusté lorsqu'un problème ou une amélioration est repéré. | À la suite des retours, l'équipe prévoit d'afficher la science associée aux disciplines dans un Sprint ultérieur. |

## 5. Les trois responsabilités Scrum

La Scrum Team partage trois responsabilités principales.

### 5.1. Product Owner

Le Product Owner cherche à maximiser la valeur du produit. Il clarifie les besoins et organise le Product Backlog selon les priorités.

**Exemple :** prioriser la consultation de la liste des disciplines avant leur modification ou leur suppression.

### 5.2. Scrum Master

Le Scrum Master aide l'équipe à comprendre et à appliquer Scrum. Il contribue à son efficacité et l'aide à lever les obstacles.

**Exemple :** faciliter les échanges pour résoudre un problème de connexion MySQL qui bloque l'affichage des disciplines.

### 5.3. Développeurs

Les Développeurs réalisent un incrément utilisable pendant chaque Sprint. Ils organisent leur travail et décident de la manière de réaliser les éléments sélectionnés.

**Exemple :** créer la liste des disciplines, le formulaire d'ajout et la validation des données.

Ces responsabilités ne représentent pas des niveaux hiérarchiques. Elles sont différentes et s'exercent au sein d'une même Scrum Team.

## 6. Les cinq événements Scrum

Le Sprint est la période de travail qui contient les quatre autres événements ainsi que les activités nécessaires pour atteindre son objectif.

| Événement | Moment et durée | Objectif |
|---|---|---|
| **Sprint** | Période fixe d'un mois maximum | Produire un incrément de valeur et atteindre l'objectif du Sprint. |
| **Sprint Planning** | Au début du Sprint | Définir l'utilité du Sprint, le travail à réaliser et la façon de l'organiser. |
| **Daily Scrum** | Chaque jour ouvré, 15 minutes maximum | Examiner l'avancement vers l'objectif et adapter le plan de travail. |
| **Sprint Review** | Vers la fin du Sprint | Examiner le résultat avec les parties prenantes et discuter des adaptations à venir. |
| **Sprint Retrospective** | Après la Review et avant le Sprint suivant | Déterminer comment améliorer la qualité et l'efficacité de l'équipe. |

> **À retenir :** le Daily Scrum n'est pas un compte rendu destiné au Scrum Master. Les Développeurs s'en servent pour organiser leur travail et progresser vers l'objectif du Sprint.

## 7. Incrément et Definition of Done (DoD)

### 7.1. Incrément

Un incrément est une partie fonctionnelle et utilisable du produit qui respecte la Definition of Done. Il s'ajoute aux incréments précédents.

**Exemple :** à la fin du premier Sprint, l'administrateur peut consulter les disciplines et en ajouter une nouvelle, à condition que son libellé dépasse quatre caractères.

### 7.2. Definition of Done

La Definition of Done (DoD) décrit le niveau de qualité commun requis pour considérer un élément comme terminé.

Pour le premier incrément de l'application de gestion de salle de sport, la DoD pourrait inclure les critères suivants :

- La liste des disciplines s'affiche sans erreur.
- Les informations affichées proviennent de MySQL.
- Le lien entre Discipline et Science est correctement affiché à l'aide d'une jointure SQL.
- L'interface reste utilisable sur ordinateur et sur mobile.
- Les critères d'acceptation sont respectés, notamment la longueur minimale du libellé.
- Les vérifications prévues sont réussies, dont les tests API GET et POST.
- Le code respecte l'architecture MVC, est intégré au produit et a été vérifié par l'équipe.

La DoD est un standard de qualité partagé, connu de l'équipe et appliqué à chaque incrément.

## 8. Application de Scrum à la salle de sport

### 8.1. Vision du produit

Permettre aux administrateurs de gérer un catalogue de disciplines sportives, de les classer par science et de préparer l'ajout futur des séances et des coachs.

### 8.2. Entités principales

| Entité | Rôle |
|---|---|
| **Discipline** | Entité principale représentant les activités sportives, comme le Yoga ou la Musculation. |
| **Science** | Catégorie servant à classer les disciplines, par exemple les Sciences du Sport ou les Sciences Humaines. |

Les associations doivent correspondre au modèle de données réellement défini dans le projet : la clé étrangère `id_science` se trouve dans la table `discipline`.

### 8.3. Exemple de Product Backlog

Le Product Backlog est une liste ordonnée et évolutive des besoins du produit. Voici quelques éléments possibles :

| Priorité indicative | Besoin utilisateur |
|---|---|
| 1 | En tant qu'administrateur, consulter la liste des disciplines pour vérifier l'offre de la salle. |
| 2 | En tant qu'administrateur, ajouter une discipline avec validation pour développer l'offre. |
| 3 | En tant qu'administrateur, associer une discipline à une science pour mieux organiser le catalogue. |

Ces propositions restent à confirmer et à détailler avec le Product Owner.

### 8.4. Exemple du premier Sprint

Pour cet exemple, le Sprint dure une semaine. L'équipe choisit la durée réelle et la conserve fixe pendant le Sprint.

**Objectif du Sprint :** permettre à l'administrateur de consulter la liste des disciplines et d'en ajouter avec validation.

| Étape | Application au projet |
|---|---|
| **Sprint Planning** | Choisir le besoin prioritaire, définir l'objectif et planifier le travail. |
| **Daily Scrum** | Examiner l'avancement chaque jour et adapter le plan, par exemple en cas de blocage MySQL. |
| **Travail des Développeurs** | Réaliser la liste, le formulaire d'ajout et la validation des données. |
| **Sprint Review** | Présenter la liste fonctionnelle et recueillir les retours, comme l'ajout de la science dans l'affichage. |
| **Sprint Retrospective** | Identifier les pratiques efficaces, comme le découpage du travail, et les points à améliorer, comme des tests réalisés trop tard. |

**Incrément attendu :** une première version fonctionnelle permettant à l'administrateur de consulter les disciplines et d'en ajouter.

**Périmètre du Sprint :** cet exemple porte sur la consultation et l'ajout des disciplines. Il ne couvre ni toute la plateforme, ni la gestion des séances et des coachs.

## 9. Préparer une soutenance de 5 à 10 minutes

| Partie | Durée indicative | Points à présenter |
|---|---:|---|
| Introduction | 30 secondes | Présenter Agile, Scrum et le projet de salle de sport. |
| Cascade et Agile | 1 minute | Expliquer leurs différences et l'intérêt des cycles courts. |
| Valeurs et piliers | 1 min 30 | Présenter les quatre valeurs et les trois piliers avec un exemple. |
| Responsabilités Scrum | 1 minute | Expliquer les rôles du Product Owner, du Scrum Master et des Développeurs. |
| Événements Scrum | 1 min 30 | Décrire les cinq événements au cours d'un Sprint. |
| Premier Sprint | 2 minutes | Présenter son objectif, le travail réalisé et l'incrément attendu. |
| Conclusion | 30 secondes | Rappeler l'importance des retours et de l'amélioration continue. |

**Exemple de conclusion orale :**

> « Pour notre application de gestion de salle de sport, Scrum nous permet d'avancer progressivement. Au premier Sprint, nous pouvons livrer une liste fonctionnelle des disciplines et permettre leur ajout. Nous présentons le résultat, recueillons les retours, puis ajustons le Sprint suivant, par exemple pour afficher la science associée ou ajouter la modification et la suppression. »

## 10. Sources de référence

- Manifeste pour le développement Agile de logiciels.
- Guide Scrum, version officielle en français.