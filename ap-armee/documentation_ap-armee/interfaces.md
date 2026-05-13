# Interfaces utilisateurs

Ce document décrit les interfaces utilisateurs visibles dans le dépôt et leurs flux.

Pages principales

1. `index.html` (page d'accueil)
   - Présentation du service.
   - Liens vers la connexion (`login.html`) et l'inscription (`register.html`).
   - Comportement JS pour afficher/masquer les liens selon la présence d'un `auth_token` dans `localStorage`.

2. `login.html` (formulaire de connexion)
   - Champs : `Email (username)` et `Mot de passe`.
   - Envoi POST vers `/api/auth/login` en JSON.
   - En cas de succès : stockage de `access_token` dans `localStorage` (`auth_token`) et redirection vers la racine.

3. `register.html` (formulaire d'inscription)
   - Champs : `Email`, `Nom` (optionnel), `Mot de passe`, `Confirmer mot de passe`.
   - Validation client des mots de passe (égalité et longueur minimale 8).
   - Envoi POST vers `/api/auth/register` en JSON.
   - En cas de succès : stockage du token et redirection.

4. `dashboard.php` (interface d'administration)
   - Onglets : `Membres`, `Équipes`, `Matchs`, `Tournois`.
   - Chaque onglet propose un formulaire de création et un tableau listant les éléments existants.
   - Les actions sont réalisées par POST classiques (non-API) vers la même page (ex: suppression via formulaire POST avec action=delete).
   - Utilise les DAO (`MembreDAO`, `EquipeDAO`, `MatchDAO`, `TournioDAO`) pour interagir avec la base.

Flux d'usage typique

- Un organisateur s'inscrit via `register.html` (appel API) puis crée un tournoi via le dashboard (ou l'API si protégé).
- Les équipes sont créées et les membres ajoutés via le dashboard.
- Les matchs sont créés (associant deux équipes) et les scores mis à jour via l'API (`PUT /api/matchs/{id}/scores`).
- Le dashboard affiche les tournois sous forme de cartes visuelles et tableaux.

Remarques d'ergonomie et sécurité

- Les pages front-end utilisent `localStorage` pour stocker le token; attention aux risques XSS.
- Le dashboard est côté serveur (PHP) et ne vérifie pas visiblement le token — il faut s'assurer que des contrôles d'accès existent sur le serveur (vérifier les includes ou l'environnement de déploiement).
- Les formulaires classiques du dashboard réalisent des opérations via POST serveur; pour une API REST complète, privilégier les appels AJAX vers l'API et une protection CSRF.

Fichiers et composants liés

- `index.html`, `login.html`, `register.html` : UI publique.
- `dashboard.php` : UI admin (PHP).
- `js/api-client.js` : client JS (si présent) pour appeler l'API (vérifier son contenu si utile).

Exigences fonctionnelles par interface

- Connexion/Inscription : validation client, affichage d'erreurs et messages utilisateur.
- Dashboard : création/suppression des entités principales, feedback utilisateur (message success/error), visualisation des tournois.