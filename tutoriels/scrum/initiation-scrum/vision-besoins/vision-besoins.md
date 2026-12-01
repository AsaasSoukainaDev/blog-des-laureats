# Atelier : Vision Produit & User Stories
## Projet : Gestion des Disciplines d'une Salle de Sport

### 1. Les notions fondamentales

*   **Vision Produit** : C'est la boussole du projet. Elle définit *pourquoi* on crée le produit et *quelle valeur* il apporte à l'utilisateur. Elle doit être courte et inspirante.
*   **Personas** : Ce sont des portraits fictifs d'utilisateurs cibles. Ils permettent à l'équipe de développement de se mettre à la place de l'utilisateur final pour prendre de meilleures décisions (fonctionnalités, design).
*   **User Story** : C'est une fonctionnalité décrite du point de vue de l'utilisateur. La structure canonique est : **"En tant que [Persona], je veux [Action] afin de [Bénéfice/Valeur]"**.
*   **Critères d'acceptation** : Ce sont les conditions que la User Story doit remplir pour être considérée comme "Terminée" (Done). Ils sont mesurables et testables (ex: "Le libellé doit faire au moins 4 caractères").
*   **MVP (Minimum Viable Product)** : C'est la version la plus basique du produit qui apporte déjà de la valeur. Il permet de tester le marché rapidement sans développer toutes les fonctionnalités.

---

### 2. Vision Produit

**Pour** les administrateurs de salle de sport et les coachs, 
**Qui** ont besoin de gérer l'organisation des activités sportives, 
**Le** système de gestion de salle de sport 
**Est un** outil web de gestion des disciplines et des séances, 
**Qui** permet de centraliser et d'organiser les cours de manière simple et rapide. 
**Contrairement à** la gestion manuelle sur papier ou Excel, 
**Notre produit** offre une base de données relationnelle fiable, accessible instantanément via une API et une interface web.

---

### 3. Les Personas

**Persona 1 : Karim, l'Administrateur**
*   **Profil :** 35 ans, gérant de la salle de sport.
*   **Objectifs :** Avoir une vue d'ensemble sur toutes les disciplines proposées, pouvoir en ajouter rapidement (ex: nouveau cours de Boxe) et s'assurer que les informations sont correctes.
*   **Contraintes :** N'a pas beaucoup de temps, veut une interface simple qui ne bugue pas.

**Persona 2 : Sarah, la Coach**
*   **Profil :** 28 ans, coach sportive.
*   **Objectifs :** Consulter rapidement la liste des disciplines pour savoir à quoi elle est rattachée et préparer ses séances.
*   **Contraintes :** Utilise son téléphone en salle, elle a besoin que l'affichage soit lisible même sur mobile.

---

### 4. User Stories & Critères d'acceptation

**US 1 : Consulter la liste des disciplines**
*   **Story :** En tant que **Karim (Administrateur)**, je veux **consulter la liste de toutes les disciplines** afin de **vérifier l'offre de la salle**.
*   **Critères d'acceptation :**
    1. La liste affiche l'ID, le libellé et la description de chaque discipline.
    2. L'ordre d'affichage est trié par ID croissant.
    3. Si la base est vide, un message "Aucune discipline trouvée" s'affiche.

**US 2 : Ajouter une nouvelle discipline**
*   **Story :** En tant que **Karim (Administrateur)**, je veux **ajouter une nouvelle discipline** afin de **développer l'offre de la salle**.
*   **Critères d'acceptation :**
    1. Le formulaire contient un champ "Libellé" et un champ "Description".
    2. Le libellé doit contenir au moins 4 caractères (sinon, message d'erreur).
    3. En cas de succès, une notification "Discipline ajoutée avec succès" s'affiche et la liste se met à jour.
    4. La discipline est bien sauvegardée dans la base MySQL.

**US 3 : Associer une discipline à une science**
*   **Story :** En tant que **Karim (Administrateur)**, je veux **choisir la science (classification) à laquelle appartient une discipline** afin de **mieux organiser le catalogue**.
*   **Critères d'acceptation :**
    1. Le formulaire d'ajout contient une liste déroulante des sciences existantes.
    2. Le champ `id_science` est obligatoire pour valider l'ajout.

---

### 5. Périmètre du MVP (Minimum Viable Product)

**✅ Inclus dans le MVP (Sprint 1) :**
*   Afficher la liste des disciplines (GET).
*   Ajouter une discipline avec validation des 4 caractères minimum (POST).
*   Interface web responsive basique (HTML/Tailwind).
*   API JSON fonctionnelle (GET/POST).

**⏳ Reporté aux versions futures (Backlog) :**
*   Modification et suppression d'une discipline (PUT/DELETE).
*   Gestion complète des Séances et des Coachs.
*   Système d'authentification (Login/Mot de passe).
*   Upload d'images pour illustrer les disciplines.