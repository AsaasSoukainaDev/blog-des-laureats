# UI Kit — Blog des Lauréats

## 1. Objectif

L'UI Kit définit les règles visuelles communes du Blog des Lauréats : couleurs, typographie, espacements et composants. Il permet de garder une interface cohérente, lisible et responsive avant de développer les pages.

## 2. Couleurs et typographie

### Palette de couleurs

| Utilisation | Classes Tailwind CSS | Rôle |
|---|---|---|
| Couleur principale | `bg-indigo-600`, `text-indigo-600` | Boutons principaux, liens et éléments actifs |
| Survol principal | `hover:bg-indigo-700` | État au survol des boutons |
| Fond de page | `bg-gray-50` | Arrière-plan général |
| Fond des cartes | `bg-white` | Cartes et zones de contenu |
| Texte principal | `text-gray-900` | Titres et contenu important |
| Texte secondaire | `text-gray-600` | Descriptions et informations complémentaires |
| Bordures | `border-gray-200` | Séparation des éléments |

### Couleurs des catégories

- Développement Web : `bg-blue-100 text-blue-700`
- Laravel : `bg-red-100 text-red-700`
- Conseils carrière : `bg-green-100 text-green-700`
- Expérience professionnelle : `bg-amber-100 text-amber-700`

### Tailles de texte

| Élément | Classes Tailwind CSS |
|---|---|
| Grand titre de page | `text-3xl md:text-5xl font-bold` |
| Titre de section | `text-2xl md:text-3xl font-semibold` |
| Titre d'une carte | `text-lg font-semibold` |
| Texte normal | `text-base text-gray-600` |
| Petit texte / date | `text-sm text-gray-500` |

### Formes et effets

- Coins arrondis : `rounded-lg`.
- Ombre légère : `shadow-sm`.
- Bordure : `border border-gray-200`.
- Conteneur centré : `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8`.
- Espacement vertical courant : `py-8` ou `py-12`.

## 3. Composants de la page d'accueil

### 3.1 Header / Navbar

**Rôle :** afficher le nom du Blog des Lauréats et permettre d'accéder à l'accueil, aux articles, aux catégories et à la connexion.

**Classes de base :** `flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3`.

- **Mobile :** afficher le logo et un bouton de menu ; le menu de navigation s'ouvre au clic.
- **Grand écran :** afficher le logo et les liens de navigation sur une seule ligne avec `md:flex`.
- **Preline UI :** utiliser un composant Navbar avec menu repliable. Le comportement du menu nécessite l'initialisation du JavaScript de Preline UI.

### 3.2 Hero Section

**Rôle :** présenter le Blog des Lauréats, expliquer sa valeur et proposer une action principale, par exemple « Découvrir les articles ».

**Classes de base :** `bg-gray-50 py-12 md:py-20 text-center`.

- **Mobile :** titre et description empilés, bouton visible et largeur adaptée avec `px-4`.
- **Grand écran :** titre plus grand avec `md:text-5xl`, contenu centré dans un conteneur `max-w-3xl`.
- **Bouton principal :** `bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg`.

### 3.3 Card / Carte article

**Rôle :** présenter un aperçu d'un article : titre, image éventuelle, catégorie, auteur, date et extrait. Un lien permet d'ouvrir l'article complet.

**Classes de base :** `bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden`.

- **Mobile :** afficher une carte par ligne avec `grid grid-cols-1 gap-6`.
- **Tablette :** afficher deux colonnes avec `sm:grid-cols-2`.
- **Grand écran :** afficher trois colonnes avec `lg:grid-cols-3`.
- **Titre :** `text-lg font-semibold text-gray-900`.
- **Extrait :** `text-sm text-gray-600`.
- **Catégorie :** utiliser les couleurs définies dans la palette.
- **Preline UI :** réutiliser le modèle de Card pour garder la même présentation sur toutes les listes d'articles.

### 3.4 Footer / Pied de page

**Rôle :** afficher les informations complémentaires : présentation du blog, liens utiles, contact et droits d'auteur.

**Classes de base :** `bg-gray-900 text-white py-8`.

- **Mobile :** organiser les informations en une seule colonne avec `grid grid-cols-1 gap-6`.
- **Grand écran :** répartir les informations en plusieurs colonnes avec `md:grid-cols-3`.
- **Liens :** `text-gray-300 hover:text-white`.
- **Texte secondaire :** `text-sm text-gray-400`.

## 4. Règles responsive

- Utiliser une approche mobile-first : les classes sans préfixe définissent le style mobile.
- Utiliser `sm:`, `md:` et `lg:` pour adapter la mise en page aux écrans plus larges.
- Garder des espacements réguliers et des textes lisibles.
- Vérifier les quatre composants sur un écran mobile et un écran d'ordinateur.

## 5. Récapitulatif des composants

| Composant | Mobile | Grand écran |
|---|---|---|
| Header | Logo et menu repliable | Logo et navigation horizontale |
| Hero | Contenu empilé et bouton visible | Grand titre et contenu centré |
| Card | Une carte par ligne | Grille de deux ou trois colonnes |
| Footer | Informations en une colonne | Informations en plusieurs colonnes |

## 6. Glossaire

- **UI Kit :** ensemble de règles visuelles et de composants réutilisables.
- **Tailwind CSS :** framework CSS qui permet de styliser les éléments avec des classes utilitaires.
- **Preline UI :** bibliothèque de composants d'interface construits avec Tailwind CSS.
- **Responsive :** adaptation de l'interface aux différentes tailles d'écran.

## 7. Validation

- [ ] La palette de couleurs et les tailles de texte sont définies avec des classes Tailwind CSS.
- [ ] Le Header, le Hero, la Card et le Footer sont décrits pour mobile et grand écran.
- [ ] Les règles responsive sont précisées.
- [ ] Cette fiche est enregistrée sur la branche `sprint0`.

