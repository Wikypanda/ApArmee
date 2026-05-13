<?php
require_once __DIR__ . '/DBConnex.php';

class MancheDAO
{
    public static function getAllManches()
    {
        try {
            $sql = "SELECT ID, SCORE FROM MANCHE";
            $stmt = DBConnex::getInstance()->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('MancheDAO::getAllManches error: ' . $e->getMessage());
            return [];
        }
    }

    public static function getMancheById($id)
    {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT ID, SCORE FROM MANCHE WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result;
        } catch (Exception $e) {
            error_log('MancheDAO::getMancheById error: ' . $e->getMessage());
            return null;
        }
    }

    public static function getManchesByTournoi($tournoiId)
    {
        if (empty($tournoiId)) {
            return [];
        }

        try {
            $sql = "SELECT m.ID, m.SCORE, ma.ID AS MATCH_ID
                    FROM MANCHE m
                    INNER JOIN MATCHS ma ON ma.ID_INCLUE = m.ID
                    WHERE ma.ID_COMPOSER = :tournoiId";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':tournoiId', $tournoiId);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('MancheDAO::getManchesByTournoi error: ' . $e->getMessage());
            return [];
        }
    }

    public static function updateMancheScore($id, $score)
    {
        if (empty($id)) {
            return false;
        }

        try {
            $sql = "UPDATE MANCHE SET SCORE = :score WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':score', $score);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('MancheDAO::updateMancheScore error: ' . $e->getMessage());
            return false;
        }
    }
}
?>
