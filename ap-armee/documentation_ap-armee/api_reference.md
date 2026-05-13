# Référence API

Ce document liste et décrit les endpoints de l'API REST exposée par le projet (fichiers `api/*.php`).

Format des réponses

Toutes les réponses sont JSON avec une structure standardisée via `ApiResponse.php` :
- `success` (bool)
- `message` (string)
- `data` (object|array|null)

Endpoints principaux

1. Authentification (`/api/auth`)
   - POST /api/auth/login
     - Body: { username, password }
     - Description: Authentifie un utilisateur; retourne access_token et données utilisateur.
   - POST /api/auth/register
     - Body: { email, password, name }
     - Description: Crée un nouvel utilisateur et retourne token.
   - GET /api/auth/me
     - Headers: Authorization: Bearer <token>
     - Description: Récupère l'utilisateur courant.

2. Tournois (`/api/tournois`)
   - GET /api/tournois
     - Description: Liste tous les tournois.
   - POST /api/tournois
     - Body: { nom, nomJeu, nbreInscription, statuts, id_gagnant? }
     - Description: Crée un tournoi (requiert un token JWT valide). Retourne le tournoi créé.
   - GET /api/tournois/{id}
     - Description: Récupère un tournoi par ID.
   - PUT /api/tournois/{id}
     - Body: { nom?, nomJeu?, statuts?, id_gagnant? }
     - Description: Met à jour un tournoi.
   - DELETE /api/tournois/{id}
     - Description: Supprime un tournoi.
   - GET /api/tournois/{id}/matchs
     - Description: Récupère les matchs d'un tournoi.
   - GET /api/tournois/{id}/equipes
     - Description: Récupère les équipes d'un tournoi.
   - GET /api/tournois/{id}/rounds
     - Description: Récupère les manches (rounds) du tournoi.

3. Equipes (`/api/equipes`)
   - GET /api/equipes
     - Description: Liste toutes les équipes.
   - POST /api/equipes
     - Body: { nom }
     - Description: Crée une équipe.
   - GET /api/equipes/{id}
     - Description: Récupère une équipe.
   - PUT /api/equipes/{id}
     - Body: { nom?, points?, image? }
     - Description: Met à jour une équipe.
   - DELETE /api/equipes/{id}
     - Description: Supprime une équipe.
   - POST /api/equipes/{id}/points
     - Body: { points }
     - Description: Ajoute des points à une équipe.

4. Matchs (`/api/matchs`)
   - GET /api/matchs
     - Description: Liste tous les matchs.
   - POST /api/matchs
     - Body: { tournoi, equipe1, equipe2, score1?, score2? }
     - Description: Crée un match.
   - GET /api/matchs/{id}
     - Description: Récupère un match.
   - PUT /api/matchs/{id}/scores
     - Body: { score_equipe1, score_equipe2 }
     - Description: Met à jour les scores d'un match.
   - GET /api/matchs/{id}/winner
     - Description: Retourne le gagnant du match (ou null si égalité).
   - DELETE /api/matchs/{id}
     - Description: Supprime un match.

5. Membres (`/api/membres`)
   - GET /api/membres
     - Description: Liste tous les membres.
   - POST /api/membres
     - Body: { pseudo, id_equipe }
     - Description: Crée un membre et l'associe à une équipe.
   - GET /api/membres/{id}
     - Description: Récupère un membre.
   - PUT /api/membres/{id}
     - Body: { pseudo?, id_equipe? }
     - Description: Met à jour un membre.
   - DELETE /api/membres/{id}
     - Description: Supprime un membre.

6. Users (`/api/users`)
   - GET /api/users/{id}
     - Description: Récupère les détails d'un utilisateur.
   - PUT /api/users/{id}
     - Body: { email?, name? }
     - Description: Met à jour un utilisateur.
   - PUT /api/users/{id}/password
     - Body: { password }
     - Description: Met à jour le mot de passe (doit être hashé côté serveur avant sauvegarde).

Sécurité et bonnes pratiques

- Toutes les routes autres que `/api/auth/*` requièrent un token JWT valide (extrait via `JWTManager::getTokenFromRequest`).
- Le token doit être envoyé via le header `Authorization: Bearer <token>` ou en query string `?token=`.
- Vérifier la robustesse de `JWTManager` en production : utiliser une clé secrète forte, rotation des clés, et validation stricte des algorithmes.

Exemples d'appels (curl)

- Login :
  curl -X POST -H "Content-Type: application/json" -d '{"username":"admin@example.com","password":"secret"}' http://localhost/ap-armee-final/api/auth/login

- Lister les tournois (avec token) :
  curl -H "Authorization: Bearer <token>" http://localhost/ap-armee-final/api/tournois

Notes

- Le routeur `api/index.php` contient de nombreuses vérifications et supporte plusieurs chemins de déploiement (fallbacks historiques).
- Les réponses utilisent `ApiResponse.php` pour standardiser le format JSON.
