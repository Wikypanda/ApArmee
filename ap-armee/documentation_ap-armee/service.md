# Service fourni

Résumé du service

AP ARMÉE est une plateforme web de gestion de tournois e-sport. Elle offre :

- La création et la gestion des tournois (nom, jeu, dates, statut, nombre d'inscriptions).
- La gestion des équipes (création, suppression, points, image).
- La gestion des membres (ajout, suppression, association à une équipe).
- La gestion des matchs et de leurs scores (création de match, mise à jour des scores, détermination du gagnant).
- Un système d'authentification basé sur JWT pour protéger les endpoints critiques (inscription, création de tournoi, etc.).
- Une API REST exposant toutes les opérations CRUD nécessaires aux ressources principales (tournois, équipes, matchs, membres, users).

Public cible

- Organisateurs de tournois e-sport.
- Administrateurs et coachs souhaitant gérer équipes, matchs et résultats.
- Développeurs souhaitant consommer l'API pour construire une interface front-end ou des intégrations.

Contraintes et choix techniques

- Langage backend : PHP (procédural + classes légères pour l'API et DAO).
- Base de données : MySQL (fichiers SQL fournis dans le dépôt pour le schéma et les données de démonstration).
- Authentification : JWT maison implémentée dans `modeles/JWTManager.php`.
- API : Routeur principal `api/index.php` qui dispatch vers des contrôleurs API (`TournoiAPI.php`, `EquipeAPI.php`, `MatchAPI.php`, `MembreAPI.php`, `AuthAPI.php`, etc.).
- Frontend simple : pages HTML pour l'accueil, la connexion et l'inscription, et dashboard en PHP pour l'administration.

Critères d'acceptation de la réalisation professionnelle

- Toutes les opérations CRUD fonctionnelles via l'API.
- Authentification et protection des routes sensibles par JWT.
- Documentation claire des endpoints et du schéma de la base de données.
- Interface d'administration (dashboard) permettant les opérations principales sans accès direct à la base de données.
- Schéma de base de données cohérent et relationnel (FK entre équipes/membres/tournois/matchs).