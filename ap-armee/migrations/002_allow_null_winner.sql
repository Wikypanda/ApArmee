-- Permettre la création de tournois sans équipe gagnante initiale
ALTER TABLE tournoi MODIFY ID_GAGNANT CHAR(32) NULL;
