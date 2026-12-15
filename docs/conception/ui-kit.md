# UI Kit – Blog des Lauréats

Ce document décrit uniquement les éléments présents dans `maquettes/index.html`.

## 1. Palette

| Usage | Classes Tailwind |
|---|---|
| Principale | `bg-indigo-600` |
| Principale au survol | `hover:bg-indigo-700` |
| Fond de page | `bg-slate-50` |
| Fond des cartes | `bg-white` |
| Texte principal | `text-slate-900` |
| Texte secondaire | `text-slate-600` |
| Bordures | `border-slate-200` |

Catégories (fond de cover / badge) :

| Catégorie | Couleur | Badge |
|---|---|---|
| Conseils Carrière | Amber | `bg-amber-100 text-amber-800` |
| Tutoriels Laravel | Indigo | `bg-indigo-100 text-indigo-800` |
| Insertion Professionnelle | Emerald | `bg-emerald-100 text-emerald-800` |
| Architecture & Bonnes Pratiques | Sky | `bg-sky-100 text-sky-800` |

## 2. Typographie

Police : pile système de Tailwind (`font-sans`).

| Élément | Classes |
|---|---|
| Titre du hero | `text-4xl sm:text-5xl font-extrabold leading-tight tracking-tight` |
| Titre de section | `text-2xl sm:text-3xl font-bold` |
| Titre d'article | `text-lg font-semibold leading-snug` |
| Texte normal | `text-base text-slate-600` |
| Métadonnées | `text-xs text-slate-600` |

## 3. Boutons

```html
<!-- Principal -->
<a class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700 focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2">
<!-- Secondaire -->
<a class="rounded-lg border border-slate-200 bg-white px-6 py-3 font-semibold hover:border-indigo-600 hover:text-indigo-600">
<!-- Filtre actif / inactif -->
<button class="rounded-lg border px-3 py-1.5 text-sm font-medium border-indigo-600 bg-indigo-600 text-white">
<button class="rounded-lg border px-3 py-1.5 text-sm font-medium border-slate-200 bg-white hover:border-indigo-600">
```

Bouton désactivé : `disabled:cursor-not-allowed disabled:text-slate-400`.

## 4. Badges de catégorie

```html
<span class="rounded-lg bg-white/90 px-2.5 py-1 text-xs font-semibold text-amber-800">Conseils Carrière</span>
```

Dans la modale : `rounded-lg px-2.5 py-1 text-xs font-semibold bg-indigo-100 text-indigo-800`.

## 5. Champ de recherche

```html
<input type="search" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/30">
```

Chaque champ est associé à un `label` (visible ou `sr-only`).

## 6. Carte d'article

```html
<article class="group relative flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
  <div class="flex aspect-video items-end p-4 bg-amber-100">…badge…</div>
  <div class="flex flex-1 flex-col p-5">…titre, extrait (line-clamp-3), auteur…</div>
</article>
```

La carte est entièrement cliquable via `after:absolute after:inset-0` sur le bouton du titre. La couverture est une zone colorée aux proportions `aspect-video` (aucune image externe).

Avatar : `h-9 w-9 rounded-full text-xs font-bold` avec les initiales.

## 7. Header / Navbar

```html
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
  <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
```

Navigation et recherche : `hidden md:flex`. Bouton hamburger : `md:hidden`, avec `aria-expanded` et menu déroulant.

## 8. Hero

```html
<section class="border-b border-slate-200 bg-white">
  <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-5 lg:py-24">
```

Statistiques : encadré `rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6`, valeurs d'exemple signalées comme telles.

## 9. Footer

```html
<footer class="mt-12 border-t border-slate-200 bg-white">
  <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-4">
```

Une colonne sur mobile, quatre à partir de `md`.

## 10. Breakpoints

| Écran | Breakpoint | Grille d'articles |
|---|---|---|
| Mobile (375 px) | par défaut | `grid-cols-1` |
| Tablette (768 px) | `sm:` / `md:` | `sm:grid-cols-2` |
| Ordinateur (1440 px) | `lg:` | `lg:grid-cols-3` |

Autres composants documentés : modale (`role="dialog"`, `aria-modal="true"`, `max-w-2xl rounded-xl`), état vide (`rounded-xl border border-dashed bg-white py-16 text-center`) et pagination (`h-10 w-10 rounded-lg border`, page active `bg-indigo-600 text-white`).
