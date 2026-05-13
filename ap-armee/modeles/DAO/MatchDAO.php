<?php
require_once __DIR__ . '/DBConnex.php';

class MatchDAO {
    
    /**
     * Récupère tous les matchs
     * @return array Liste de tous les matchs
     */
    public static function getAllMatchs() {
        try {
            $sql = "SELECT ID, ID_COMPOSER, ID_INCLUE, SCOREEQ1, SCOREEQ2 FROM MATCHS";
            $stmt = DBConnex::getInstance()->query($sql);
            $matchs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($matchs as &$match) {
                $match['EQUIPES'] = self::getTeamsForMatch($match['ID']);
            }
            return $matchs;
        } catch (Exception $e) {
            error_log('MatchDAO::getAllMatchs error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Récupère un match spécifique par ID
     * @param string $id L'ID du match
     * @return array|null Les détails du match ou null
     */
    public static function getMatchById($id) {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT ID, ID_COMPOSER, ID_INCLUE, SCOREEQ1, SCOREEQ2 FROM MATCHS WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result === false) {
                return null;
            }
            $result['EQUIPES'] = self::getTeamsForMatch($result['ID']);
            return $result;
        } catch (Exception $e) {
            error_log('MatchDAO::getMatchById error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Récupère tous les matchs d'un tournoi
     * @param string $tournioId L'ID du tournoi
     * @return array Liste des matchs du tournoi
     */
    public static function getMatchsByTournoi($tournoiId) {
        if (empty($tournoiId)) {
            return [];
        }

        try {
            $sql = "SELECT ID, ID_COMPOSER, ID_INCLUE, SCOREEQ1, SCOREEQ2 FROM MATCHS WHERE ID_COMPOSER = :tournoiId";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':tournoiId', $tournoiId);
            $stmt->execute();
            $matchs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($matchs as &$match) {
                $match['EQUIPES'] = self::getTeamsForMatch($match['ID']);
            }
            return $matchs;
        } catch (Exception $e) {
            error_log('MatchDAO::getMatchsByTournoi error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Crée un nouveau match
     * @param string $tournioId ID du tournoi
     * @param string $equipe1Id ID de l'équipe 1
     * @param string $equipe2Id ID de l'équipe 2
     * @param int $score1 Score équipe 1 (optionnel)
     * @param int $score2 Score équipe 2 (optionnel)
     * @return array|null Les détails du match créé ou null en cas d'erreur
     */
    public static function createMatch($tournoiId, $equipe1Id, $equipe2Id, $score1 = 0, $score2 = 0) {
        if (empty($tournoiId) || empty($equipe1Id) || empty($equipe2Id)) {
            error_log('MatchDAO::createMatch error: paramètres obligatoires manquants');
            return null;
        }

        try {
            $id = uniqid('MATCH_', true);
            $mancheId = uniqid('MANCHE_', true);
            $scoreManche = $score1 . '-' . $score2;

            $mancheSql = "INSERT INTO MANCHE (ID, SCORE) VALUES (:id, :score)";
            $mancheStmt = DBConnex::getInstance()->prepare($mancheSql);
            $mancheStmt->bindValue(':id', $mancheId);
            $mancheStmt->bindValue(':score', $scoreManche);
            $mancheStmt->execute();
            
            $sql = "INSERT INTO MATCHS (ID, ID_COMPOSER, ID_INCLUE, SCOREEQ1, SCOREEQ2) 
                    VALUES (:id, :tournoiId, :mancheId, :score1, :score2)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':tournoiId', $tournoiId);
            $stmt->bindValue(':mancheId', $mancheId);
            $stmt->bindValue(':score1', (int)$score1);
            $stmt->bindValue(':score2', (int)$score2);
            
            $stmt->execute();

            self::addMatchTeams($id, [$equipe1Id, $equipe2Id]);
            
            return self::getMatchById($id);
        } catch (Exception $e) {
            error_log('MatchDAO::createMatch error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Met à jour un match (scores)
     * @param string $id L'ID du match
     * @param int $score1 Score de l'équipe 1
     * @param int $score2 Score de l'équipe 2
     * @return array|null Les détails du match mis à jour ou null en cas d'erreur
     */
    public static function updateMatchScores($id, $score1, $score2) {
        if (empty($id) || !is_numeric($score1) || !is_numeric($score2)) {
            return null;
        }

        try {
            $match = self::getMatchById($id);
            if (!$match) {
                return null;
            }

            $sql = "UPDATE MATCHS SET SCOREEQ1 = :score1, SCOREEQ2 = :score2 WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':score1', (int)$score1);
            $stmt->bindValue(':score2', (int)$score2);
            $stmt->execute();

            if (!empty($match['ID_INCLUE'])) {
                $scoreManche = $score1 . '-' . $score2;
                $mancheSql = "UPDATE MANCHE SET SCORE = :score WHERE ID = :id";
                $mancheStmt = DBConnex::getInstance()->prepare($mancheSql);
                $mancheStmt->bindValue(':score', $scoreManche);
                $mancheStmt->bindValue(':id', $match['ID_INCLUE']);
                $mancheStmt->execute();
            }

            return self::getMatchById($id);
        } catch (Exception $e) {
            error_log('MatchDAO::updateMatchScores error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Supprime un match
     * @param string $id L'ID du match
     * @return bool True si succès, false sinon
     */
    public static function deleteMatch($id) {
        if (empty($id)) {
            return false;
        }

        try {
            $match = self::getMatchById($id);
            if (!$match) {
                return false;
            }

            $sql = "DELETE FROM MATCHS WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            return true;
        } catch (Exception $e) {
            error_log('MatchDAO::deleteMatch error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtient le gagnant d'un match
     * @param string $id L'ID du match
     * @return string|null L'équipe gagnante ou null
     */
    public static function getWinner($id) {
        $match = self::getMatchById($id);
        if (!$match) {
            return null;
        }

        $score1 = (int)$match['SCOREEQ1'];
        $score2 = (int)$match['SCOREEQ2'];
        $teams = self::getTeamsForMatch($id);

        if (count($teams) < 2) {
            return null;
        }

        if ($score1 > $score2) {
            return $teams[0];
        } elseif ($score2 > $score1) {
            return $teams[1];
        }

        return null; // Égalité
    }

    /**
     * Récupère les équipes d'un match
     * @param string $matchId
     * @return array
     */
    private static function getTeamsForMatch($matchId) {
        if (empty($matchId)) {
            return [];
        }

        try {
            $sql = "SELECT ID FROM JOUER WHERE ID_1 = :matchId";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':matchId', $matchId);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return array_map(fn($row) => $row['ID'], $rows);
        } catch (Exception $e) {
            error_log('MatchDAO::getTeamsForMatch error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Associe des équipes à un match via la table jouer
     * @param string $matchId
     * @param array $teamIds
     * @return void
     */
    private static function addMatchTeams($matchId, array $teamIds): void {
        if (empty($matchId) || empty($teamIds)) {
            return;
        }

        try {
            $sql = "INSERT INTO JOUER (ID, ID_1) VALUES (:teamId, :matchId)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            foreach ($teamIds as $teamId) {
                $stmt->bindValue(':teamId', $teamId);
                $stmt->bindValue(':matchId', $matchId);
                $stmt->execute();
            }
        } catch (Exception $e) {
            error_log('MatchDAO::addMatchTeams error: ' . $e->getMessage());
        }
    }
}
?>
