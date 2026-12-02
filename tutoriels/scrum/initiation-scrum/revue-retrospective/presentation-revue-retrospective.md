---
marp: true
theme: default
size: 16:9
paginate: true
header: "Solicode — Sprint Review & Rétrospective"
footer: "Asaas Soukayna | Solicode Tanger"
---

<!-- _class: lead -->
<img src="../../../../presentations/images/ofppt_logo.png" width="140" alt="Logo OFPPT">
<img src="../../../../presentations/images/solicode-logo.png" width="140" alt="Logo SoliCode">

# Valider l'incrément et s'améliorer

### Projet : Gestion des Disciplines (Salle de Sport)

- **Apprenante** : Asaas Soukayna
- **Encadrant** : ES-Sarraj Fouad
- **Établissement** : Solicode Tanger
- **Date** : 2 décembre 2026

---

# Sommaire

1. Sprint Review vs Sprint Retrospective
2. La démonstration en direct (Live)
3. Les feedbacks collectés
4. Le bilan de la rétrospective
5. Le plan d'actions pour le Sprint 2

---

# 1. Review vs Retrospective

| Sprint Review | Sprint Retrospective |
| :--- | :--- |
| **Axée sur le produit** | **Axée sur l'équipe** |
| On montre le logiciel | On analyse le processus |
| Feedback utilisateur | Amélioration interne |
| Démonstration en direct | Discussion bienveillante |

*Deux rituels complémentaires pour valider et s'améliorer.*

---

# 2. La démonstration en direct

**Scénario d'usage réel :**
1. Ouvrir l'interface de gestion des disciplines.
2. Montrer la liste des disciplines existantes.
3. Ajouter une nouvelle discipline ("Boxe").
4. Vérifier que la liste se met à jour.
5. Tester une erreur (libellé trop court) → message d'erreur.
---

**Vérification de la DoD :**
- [x] Architecture MVC respectée.
- [x] Exceptions gérées.
- [x] Tests GET/POST fonctionnels.
- [x] Interface responsive.

---

# 3. Les feedbacks collectés

**Retours utilisateurs :**

| Feedback | Ajustement du Backlog |
| :--- | :--- |
| "Pouvoir modifier une discipline" | Ajouter l'US-04 de modification (Should Have). |
| "Voir la science associée" | Ajouter l'US-05 (Jointure SQL) au Sprint 2. |
| "Bouton trop petit sur mobile" | Ajouter une micro-tâche d'accessibilité (44x44px). |

*Chaque feedback devient une nouvelle priorité.*

---

# 4. Le bilan de la rétrospective

**Ce qui a bien fonctionné :**
- Communication fluide.
- Découpage en micro-tâches efficace.
- Respect de l'architecture MVC.

**Ce qui n'a pas fonctionné :**
- Perte de temps sur la configuration MySQL (port, mot de passe).
- Test de validation trop tardif.

---

# 5. Plan d'actions (Sprint 2)

| Action | Responsable | Mesure de réussite |
| :--- | :--- | :--- |
| Documenter `Database.php` (port, mot de passe) | Asaas | Aucun temps perdu sur MySQL. |
| Tester avec Postman avant l'interface HTML | Asaas | Controller validé avant le front. |
| Vérifier le responsive dès la fin de chaque tâche CSS | Asaas | Aucune retouche de dernière minute. |

*Des actions concrètes, mesurables et attribuées.*

---

# Conclusion

- La **Sprint Review** valide le produit avec des démonstrations live.
- Les **feedbacks** ajustent le Product Backlog.
- La **Rétrospective** améliore le fonctionnement de l'équipe.
- Le **plan d'actions** garantit une amélioration continue.

**Prêt pour le Sprint 2 !**