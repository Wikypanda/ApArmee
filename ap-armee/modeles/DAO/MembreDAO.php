<?php
require_once __DIR__ . '/DBConnex.php';

class MembreDAO {
    
    /**
     * Récupère tous les membres
     * @return array Liste de tous les membres
     */
    public static function getAllMembres() {
        try {
            $sql = "SELECT ID, PSEUDO, ID_REL_3 FROM MEMBRE";
            $stmt = DBConnex::getInstance()->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('MembreDAO::getAllMembres error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupère un membre spécifique par ID
     * @param string $id L'ID du membre
     * @return array|null Les détails du membre ou null
     */
    public static function getMembreById($id) {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT ID, PSEUDO, ID_REL_3 FROM MEMBRE WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result;
        } catch (Exception $e) {
            error_log('MembreDAO::getMembreById error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Crée un nouveau membre
     * @param string $pseudo Pseudo du membre
     * @param string $idRel3 ID de la relation (équipe)
     * @return string|bool ID du nouveau membre ou false si erreur
     */
    public static function createMembre($pseudo, $idRel3) {
        if (empty($pseudo) || empty($idRel3)) {
            return false;
        }

        try {
            // Générer un ID unique pour le membre
            $id = uniqid('MEMBRE_');
            
            $sql = "INSERT INTO MEMBRE (ID, PSEUDO, ID_REL_3) VALUES (:id, :pseudo, :id_rel_3)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':pseudo', $pseudo);
            $stmt->bindValue(':id_rel_3', $idRel3);
            if ($stmt->execute()) {
                return $id;
            }
            return false;
        } catch (Exception $e) {
            error_log('MembreDAO::createMembre error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Met à jour un membre
     * @param string $id ID du membre
     * @param string $pseudo Pseudo du membre
     * @param int $idRel3 ID de la relation
     * @return bool True si succès, false sinon
     */
    public static function updateMembre($id, $pseudo, $idRel3) {
        if (empty($id) || empty($pseudo) || empty($idRel3)) {
            return false;
        }

        try {
            $sql = "UPDATE MEMBRE SET PSEUDO = :pseudo, ID_REL_3 = :id_rel_3 WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':pseudo', $pseudo);
            $stmt->bindValue(':id_rel_3', $idRel3);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('MembreDAO::updateMembre error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Supprime un membre
     * @param string $id ID du membre
     * @return bool True si succès, false sinon
     */
    public static function deleteMembre($id) {
        if (empty($id)) {
            return false;
        }

        try {
            $sql = "DELETE FROM MEMBRE WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('MembreDAO::deleteMembre error: ' . $e->getMessage());
            return false;
        }
    }
}
?>
