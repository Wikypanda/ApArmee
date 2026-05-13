# Notes, vérifications et améliorations proposées

Vérifications rapides déjà effectuées

- Lecture des fichiers principaux : `index.html`, `login.html`, `register.html`, `dashboard.php`, `api/index.php`, `api/*.php`, `modeles/JWTManager.php`, `modeles/UtilisateurDAO.php`, et le dump SQL `aparmee (1).sql`.
- Identification des ressources principales et des flux.

Problèmes potentiels et recommandations

1. Sécurité JWT
   - La clé secrète dans `JWTManager::$secret` est une valeur placeholder. En production, utiliser une clé robuste stockée en variable d'environnement.
   - Ajouter la vérification d'algorithme et éviter les vulnérabilités liées à l'utilisation d'algorithmes non sécurisés.
   - Prévoir rotation de clés et blacklist pour l'expiration manuelle.

2. Stockage du token côté client
   - Le projet stocke le token dans `localStorage` (vulnérable au XSS). Préférer cookies HttpOnly + SameSite pour mieux protéger le token.

3. Validation côté serveur
   - Certains contrôleurs semblent supposer la présence de certains champs (ex: `id_gagnant` lors de la création de tournoi). Harmoniser la validation et rendre des champs facultatifs si le schéma le permet.

4. Types et schéma SQL
   - Remplacer `char(32)` pour des identifiants personnalisés par `CHAR(36)` (UUID) ou `VARCHAR(64)`.
   - Utiliser des types `DATE`/`DATETIME` pour les dates.

5. API RESTful
   - Le dashboard utilise des POST classiques (formulaires) côté serveur pour les actions admin. Pour une meilleure séparation, migrer vers une UI SPA qui consomme l'API via AJAX.
   - Ajouter gestion des codes d'erreurs HTTP plus précis et messages d'erreur utilisateurs.

6. Tests et CI
   - Ajouter des tests unitaires pour les DAO et les API (ex: PHPUnit).
   - Intégrer une pipeline CI pour exécuter les tests et vérifier le linting.

7. Documenter et automatiser les migrations
   - Utiliser un outil de migrations (Phinx ou Doctrine Migrations) plutôt que des scripts SQL isolés.

Tâches proposées (priorisées)

- Court terme (faible risque):
  - Mettre la clé JWT en variable d'environnement.
  - Rendre `ID_GAGNANT` nullable et adapter `TournoiAPI::create` pour ne pas exiger ce champ.
  - Corriger les typographies et uniformiser les noms de colonnes.

- Moyen terme:
  - Remplacer le stockage du token par cookie HttpOnly.
  - Ajouter validation et sanitation côté serveur (prepared statements déjà utilisés, mais valider les payloads).
  - Écrire tests unitaires pour DAO.

- Long terme:
  - Refactorer le front-end pour appeler exclusivement l'API (SPA), améliorer UX, ajouter pagination et filtres.
  - Mettre en place CI/CD et déploiement.

Comment utiliser cette documentation

- Le dossier `documentation_ap-armee` à la racine du projet contient tous les fichiers nécessaires.
- Lire `README.md` puis `service.md` pour le descriptif global, `interfaces.md` pour les pages et le flux utilisateur, `db_schema.md` pour le schéma, et `api_reference.md` pour les endpoints.

Si vous voulez, je peux :
- Générer un diagramme ER (image) à partir du SQL.
- Transformer la documentation en un PDF ou en une page HTML stylée.
- Implémenter les corrections de code listées (par ex. rendre `id_gagnant` nullable, sécuriser JWT, ajouter tests).
