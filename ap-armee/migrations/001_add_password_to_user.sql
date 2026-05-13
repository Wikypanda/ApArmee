-- Migration: Ajouter le champ PASSWORD Ã  la table user
-- Date: 2025-12-12

ALTER TABLE user ADD COLUMN PASSWORD VARCHAR(255) AFTER EMAIL;

-- CrÃ©er un index sur EMAIL pour amÃ©liorer les performances
ALTER TABLE user ADD UNIQUE INDEX idx_email (EMAIL);
