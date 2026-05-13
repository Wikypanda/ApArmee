<?php
require_once __DIR__ . '/DBConnex.php';

class TournioDAO {
    
    /**
     * Récupère tous les tournois disponibles
     * @return array Liste de tous les tournois
     */
    public static function getAllTournois() {
        try {
            $sql = "SELECT ID, NOM, NOMJEU, STATUTS FROM TOURNOI";
            $stmt = DBConnex::getInstance()->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('TournioDAO::getAllTournois error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupère un tournoi spécifique par ID
     * @param string $id L'ID du tournoi
     * @return array|null Les détails du tournoi ou null
     */
    public static function getTournioById($id) {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT ID, ID_GAGNANT, ID_REL_1, NOM, NOMJEU, STATUTS, NBREINSCRIPTION FROM TOURNOI WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result;
        } catch (Exception $e) {
            error_log('TournioDAO::getTournioById error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Crée un nouveau tournoi
     * @param string $nom Nom du tournoi
     * @param string $nomJeu Nom du jeu
     * @param int $nbreInscription Nombre d'équipes (minimum 2)
     * @return array|null Les détails du tournoi créé ou null en cas d'erreur
     */
    public static function createTournio($nom, $nomJeu, $nbreInscription, $statuts = 'Créé', $userId = null, $idGagnant = null) {
        // Validation des entrées
        if (empty($nom) || empty($nomJeu)) {
            error_log('TournioDAO::createTournio error: nom ou nomJeu vide');
            return null;
        }

        if (!is_numeric($nbreInscription) || $nbreInscription < 2) {
            error_log('TournioDAO::createTournio error: nbreInscription doit être >= 2');
            return null;
        }

        if (empty($userId)) {
            error_log('TournioDAO::createTournio error: userId manquant');
            return null;
        }

        try {
            // Générer un ID unique
            $id = uniqid('TOURNOI_', true);
            
        $sql = "INSERT INTO TOURNOI (ID, ID_GAGNANT, ID_REL_1, NOM, NOMJEU, STATUTS, NBREINSCRIPTION) 
            VALUES (:id, :idGagnant, :idRel1, :nom, :nomJeu, :statuts, :nbreInscription)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
        $stmt->bindValue(':idGagnant', $idGagnant);
        $stmt->bindValue(':idRel1', $userId);
            $stmt->bindValue(':nom', $nom);
            $stmt->bindValue(':nomJeu', $nomJeu);
        $stmt->bindValue(':statuts', $statuts);
            $stmt->bindValue(':nbreInscription', (int)$nbreInscription);
            
            $stmt->execute();
            
            // Retourner le tournoi créé
            return self::getTournioById($id);
        } catch (Exception $e) {
            error_log('TournioDAO::createTournio error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Met à jour un tournoi
     * @param string $id L'ID du tournoi
     * @param string $nom Nouveau nom (optionnel)
     * @param string $nomJeu Nouveau jeu (optionnel)
     * @param string $statuts Nouveau statut (optionnel)
     * @return array|null Les détails du tournoi mis à jour ou null en cas d'erreur
     */
    public static function updateTournio($id, $nom = null, $nomJeu = null, $statuts = null, $idGagnant = null) {
        if (empty($id)) {
            return null;
        }

        try {
            // Vérifier que le tournoi existe
            $tournio = self::getTournioById($id);
            if (!$tournio) {
                return null;
            }

            $updates = [];
            $bindings = [':id' => $id];

            if ($nom !== null && $nom !== '') {
                $updates[] = "NOM = :nom";
                $bindings[':nom'] = $nom;
            }

            if ($nomJeu !== null && $nomJeu !== '') {
                $updates[] = "NOMJEU = :nomJeu";
                $bindings[':nomJeu'] = $nomJeu;
            }

            if ($statuts !== null && $statuts !== '') {
                $updates[] = "STATUTS = :statuts";
                $bindings[':statuts'] = $statuts;
            }

            if ($idGagnant !== null && $idGagnant !== '') {
                $updates[] = "ID_GAGNANT = :idGagnant";
                $bindings[':idGagnant'] = $idGagnant;
            }

            // Si aucun champ à modifier, retourner le tournio actuel
            if (empty($updates)) {
                return $tournio;
            }

            $sql = "UPDATE TOURNOI SET " . implode(', ', $updates) . " WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);

            foreach ($bindings as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->execute();
            return self::getTournioById($id);
        } catch (Exception $e) {
            error_log('TournioDAO::updateTournio error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Supprime un tournoi
     * @param string $id L'ID du tournoi
     * @return bool True si succès, false sinon
     */
    public static function deleteTournio($id) {
        if (empty($id)) {
            return false;
        }

        try {
            // Vérifier que le tournio existe
            $tournio = self::getTournioById($id);
            if (!$tournio) {
                return false;
            }

            $sql = "DELETE FROM TOURNOI WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            return true;
        } catch (Exception $e) {
            error_log('TournioDAO::deleteTournio error: ' . $e->getMessage());
            return false;
        }
    }
}
?>
