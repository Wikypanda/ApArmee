# Base de données et MEA

Ce document décrit la structure de la base de données présente dans `aparmee (1).sql` et son interprétation sous forme de Modèle Entité-Association (MEA) simplifié.

Fichiers source

- `aparmee (1).sql` : dump SQL complet contenant la création des tables et des données d'exemple.
- `migrations/001_add_password_to_user.sql` : migration pour ajouter `PASSWORD` à la table `user`.

Tables principales

1. `user`
   - ID (char(32), PK)
   - EMAIL (char(32), UNIQUE)
   - PASSWORD (varchar(255), nullable) — ajouté par migration
   - NAME (char(32), nullable)

2. `equipe`
   - ID (char(32), PK)
   - NOM (char(32))
   - POINTS (char(32))
   - IMAGE (char(32), nullable)

3. `membre`
   - ID (char(32), PK)
   - ID_REL_3 (char(32), FK -> equipe.ID)
   - PSEUDO (char(32))

4. `tournoi`
   - ID (char(32), PK)
   - ID_GAGNANT (char(32), FK -> equipe.ID, nullable)
   - ID_REL_1 (char(32), FK -> user.ID)
   - NOM (char(32))
   - NOMJEU (char(32))
   - DATEDEB, DATEFIN, DATDEBINSCR, DATEFININSCR (char(32))
   - TYPEDETOURNOI, STATUTS, NBREINSCRIPTION (char(32))

5. `matchs`
   - ID (char(32), PK)
   - ID_COMPOSER (char(32), FK -> tournoi.ID)
   - ID_INCLUE (char(32), FK -> manche.ID)
   - SCOREEQ1, SCOREEQ2 (char(32))

6. `manche`
   - ID (char(32), PK)
   - SCORE (char(32))

7. `jouer` (table de relation matchs <-> equipes)
   - ID (char(32), FK -> equipe.ID)
   - ID_1 (char(32), FK -> matchs.ID)
   - PK (ID, ID_1)

8. `participer` (table de relation tournois <-> equipes)
   - ID (char(32), FK -> equipe.ID)
   - ID_1 (char(32), FK -> tournoi.ID)
   - PK (ID, ID_1)

Contraintes et remarques

- Les colonnes utilisent majoritairement `char(32)` pour les identifiants — format customisé (ex: `TOURNOI_877357da`).
- `user.EMAIL` possède un index unique `idx_email`.
- `tournoi.ID_GAGNANT` est nullable dans le dump final mais certaines versions du code attendent sa présence lors de la création (voir `TournoiAPI::create` qui vérifie `id_gagnant`).
- Les tables `jouer` et `participer` implémentent des relations N-N (équipes<->matchs, équipes<->tournois).

MEA (Modèle Entité-Association) simplifié

- Entités : User, Tournoi, Equipe, Membre, Match, Manche
- Associations :
  - User (1) --- (N) Tournoi (créateur)
  - Tournoi (1) --- (N) Match
  - Equipe (N) --- (N) Tournoi (via `participer`)
  - Equipe (N) --- (N) Match (via `jouer`)
  - Equipe (1) --- (N) Membre
  - Match (1) --- (1) Manche (relation via `ID_INCLUE` qui référence `manche.ID`)

Recommandations d'amélioration du schéma

- Utiliser des types plus appropriés pour les dates (`DATE`, `DATETIME`) au lieu de `char(32)` pour `DATEDEB`, `DATEFIN`, etc.
- Uniformiser les noms de colonnes (ex : `SCOREEQ1` vs `SCORE1`) et normaliser la casse.
- Rendre `ID_GAGNANT` nullable et ajuster la logique d'insertion pour éviter les erreurs lors de la création.
- Remplacer `char(32)` par `VARCHAR(64)` ou `CHAR(36)` si UUID standardisé est utilisé.
- Ajouter des contraintes ON DELETE / ON UPDATE pour maintenir l'intégrité référentielle lors des suppressions.

Exemple de requêtes utiles

- Lister tous les matchs d'un tournoi :
  SELECT m.* FROM matchs m WHERE m.ID_COMPOSER = 'TOURNOI_...';

- Récupérer les équipes d'un tournoi :
  SELECT e.* FROM equipe e JOIN participer p ON e.ID = p.ID WHERE p.ID_1 = 'TOURNOI_...';

- Récupérer les membres d'une équipe :
  SELECT * FROM membre WHERE ID_REL_3 = 'EQUIPE_...';
