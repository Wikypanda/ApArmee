<?php
require_once __DIR__ . '/DBConnex.php';

class EquipeDAO {
    
    /**
     * Récupère toutes les équipes
     * @return array Liste de toutes les équipes
     */
    public static function getAllEquipes() {
        try {
            $sql = "SELECT ID, NOM, POINTS, IMAGE FROM EQUIPE";
            $stmt = DBConnex::getInstance()->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('EquipeDAO::getAllEquipes error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupère toutes les équipes d'un tournoi
     * @param string $tournoiId
     * @return array
     */
    public static function getEquipesByTournoi($tournoiId) {
        if (empty($tournoiId)) {
            return [];
        }

        try {
            $sql = "SELECT e.ID, e.NOM, e.POINTS, e.IMAGE
                    FROM EQUIPE e
                    INNER JOIN PARTICIPER p ON p.ID = e.ID
                    WHERE p.ID_1 = :tournoiId";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':tournoiId', $tournoiId);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('EquipeDAO::getEquipesByTournoi error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupère une équipe spécifique par ID
     * @param string $id L'ID de l'équipe
     * @return array|null Les détails de l'équipe ou null
     */
    public static function getEquipeById($id) {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT ID, NOM, POINTS, IMAGE FROM EQUIPE WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result;
        } catch (Exception $e) {
            error_log('EquipeDAO::getEquipeById error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Crée une nouvelle équipe
     * @param string $nom Nom de l'équipe
     * @param int $points Points initiaux
     * @param string $image Image de l'équipe (optionnel)
     * @return array|null Les détails de l'équipe créée ou null en cas d'erreur
     */
    public static function createEquipe($nom, $points = 0, $image = null) {
        if (empty($nom)) {
            error_log('EquipeDAO::createEquipe error: nom vide');
            return null;
        }

        try {
            $id = uniqid('EQUIPE_', true);
            
            $sql = "INSERT INTO EQUIPE (ID, NOM, POINTS, IMAGE) 
                    VALUES (:id, :nom, :points, :image)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':nom', $nom);
            $stmt->bindValue(':points', (int)$points);
            $stmt->bindValue(':image', $image);
            
            $stmt->execute();
            
            return self::getEquipeById($id);
        } catch (Exception $e) {
            error_log('EquipeDAO::createEquipe error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ajoute une équipe à un tournoi
     * @param string $equipeId
     * @param string $tournoiId
     * @return bool
     */
    public static function addEquipeToTournoi($equipeId, $tournoiId) {
        if (empty($equipeId) || empty($tournoiId)) {
            return false;
        }

        try {
            $sql = "INSERT INTO PARTICIPER (ID, ID_1) VALUES (:equipeId, :tournoiId)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':equipeId', $equipeId);
            $stmt->bindValue(':tournoiId', $tournoiId);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('EquipeDAO::addEquipeToTournoi error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Retire une équipe d'un tournoi
     * @param string $equipeId
     * @param string $tournoiId
     * @return bool
     */
    public static function removeEquipeFromTournoi($equipeId, $tournoiId) {
        if (empty($equipeId) || empty($tournoiId)) {
            return false;
        }

        try {
            $sql = "DELETE FROM PARTICIPER WHERE ID = :equipeId AND ID_1 = :tournoiId";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':equipeId', $equipeId);
            $stmt->bindValue(':tournoiId', $tournoiId);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('EquipeDAO::removeEquipeFromTournoi error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Met à jour une équipe
     * @param string $id L'ID de l'équipe
     * @param string $nom Nouveau nom (optionnel)
     * @param int $points Nouveaux points (optionnel)
     * @param string $image Nouvelle image (optionnel)
     * @return array|null Les détails de l'équipe mise à jour ou null en cas d'erreur
     */
    public static function updateEquipe($id, $nom = null, $points = null, $image = null) {
        if (empty($id)) {
            return null;
        }

        try {
            $equipe = self::getEquipeById($id);
            if (!$equipe) {
                return null;
            }

            $updates = [];
            $bindings = [':id' => $id];

            if ($nom !== null && $nom !== '') {
                $updates[] = "NOM = :nom";
                $bindings[':nom'] = $nom;
            }

            if ($points !== null && $points !== '') {
                $updates[] = "POINTS = :points";
                $bindings[':points'] = (int)$points;
            }

            if ($image !== null && $image !== '') {
                $updates[] = "IMAGE = :image";
                $bindings[':image'] = $image;
            }

            if (empty($updates)) {
                return $equipe;
            }

            $sql = "UPDATE EQUIPE SET " . implode(', ', $updates) . " WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);

            foreach ($bindings as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->execute();
            return self::getEquipeById($id);
        } catch (Exception $e) {
            error_log('EquipeDAO::updateEquipe error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Supprime une équipe
     * @param string $id L'ID de l'équipe
     * @return bool True si succès, false sinon
     */
    public static function deleteEquipe($id) {
        if (empty($id)) {
            return false;
        }

        try {
            $equipe = self::getEquipeById($id);
            if (!$equipe) {
                return false;
            }

            $sql = "DELETE FROM EQUIPE WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            return true;
        } catch (Exception $e) {
            error_log('EquipeDAO::deleteEquipe error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Augmente les points d'une équipe
     * @param string $id L'ID de l'équipe
     * @param int $points Points à ajouter
     * @return array|null L'équipe mise à jour ou null en cas d'erreur
     */
    public static function addPoints($id, $points = 1) {
        if (empty($id) || !is_numeric($points)) {
            return null;
        }

        try {
            $equipe = self::getEquipeById($id);
            if (!$equipe) {
                return null;
            }

            $newPoints = (int)$equipe['POINTS'] + (int)$points;
            return self::updateEquipe($id, null, $newPoints, null);
        } catch (Exception $e) {
            error_log('EquipeDAO::addPoints error: ' . $e->getMessage());
            return null;
        }
    }
}
?>
