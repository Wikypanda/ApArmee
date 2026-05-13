<?php
/**
 * API MATCHS - Gestion complete des matchs et des resultats
 */

require_once __DIR__ . '/../modeles/DAO/MatchDAO.php';
require_once __DIR__ . '/../modeles/DAO/EquipeDAO.php';
require_once __DIR__ . '/ApiResponse.php';

class MatchAPI
{
    public static function list()
    {
        try {
            $matchs = MatchDAO::getAllMatchs();
            if (empty($matchs)) {
                return ApiResponse::success([], 'Aucun match trouvé');
            }
            return ApiResponse::success($matchs, 'Matchs récupérés avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des matchs');
        }
    }

    public static function get($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du match requis');
            }
            $match = MatchDAO::getMatchById($id);
            if (!$match) {
                return ApiResponse::notFound('Match non trouvé');
            }
            return ApiResponse::success($match, 'Match récupéré avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération du match');
        }
    }

    public static function getByTournoi($tournoiId)
    {
        try {
            if (empty($tournoiId)) {
                return ApiResponse::unprocessable('ID du tournoi requis');
            }
            $matchs = MatchDAO::getMatchsByTournoi($tournoiId);
            if (empty($matchs)) {
                return ApiResponse::success([], 'Aucun match trouvé pour ce tournoi');
            }
            return ApiResponse::success($matchs, 'Matchs du tournoi récupérés avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des matchs du tournoi');
        }
    }

    public static function create($data)
    {
        try {
            $tournoi = $data['tournoi'] ?? $data['id_tournoi'] ?? null;
            $equipe1 = $data['equipe1'] ?? $data['id_equipe1'] ?? null;
            $equipe2 = $data['equipe2'] ?? $data['id_equipe2'] ?? null;

            if (empty($equipe1) || empty($equipe2) || empty($tournoi)) {
                return ApiResponse::unprocessable('Équipe 1, Équipe 2 et Tournoi requis');
            }
            $score1 = $data['score_equipe1'] ?? $data['score1'] ?? 0;
            $score2 = $data['score_equipe2'] ?? $data['score2'] ?? 0;
            $match = MatchDAO::createMatch($tournoi, $equipe1, $equipe2, $score1, $score2);
            if (!$match) {
                return ApiResponse::serverError('Erreur lors de la création du match');
            }
            return ApiResponse::created($match, 'Match créé avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la création du match');
        }
    }

    public static function updateScores($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du match requis');
            }
            $match = MatchDAO::getMatchById($id);
            if (!$match) {
                return ApiResponse::notFound('Match non trouvé');
            }
            $score1 = $data['score_equipe1'] ?? $data['score1'] ?? null;
            $score2 = $data['score_equipe2'] ?? $data['score2'] ?? null;
            if ($score1 === null || $score2 === null) {
                return ApiResponse::unprocessable('Score 1 et Score 2 requis');
            }
            $success = MatchDAO::updateMatchScores($id, $score1, $score2);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors de la mise à jour des scores');
            }
            $match = MatchDAO::getMatchById($id);
            return ApiResponse::success($match, 'Scores mis à jour avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la mise à jour des scores');
        }
    }

    public static function delete($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du match requis');
            }
            $match = MatchDAO::getMatchById($id);
            if (!$match) {
                return ApiResponse::notFound('Match non trouvé');
            }
            $success = MatchDAO::deleteMatch($id);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors de la suppression du match');
            }
            return ApiResponse::success(null, 'Match supprimé avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la suppression du match');
        }
    }

    public static function getWinner($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du match requis');
            }
            $match = MatchDAO::getMatchById($id);
            if (!$match) {
                return ApiResponse::notFound('Match non trouvé');
            }
            $score1 = (int)$match['SCORE1'];
            $score2 = (int)$match['SCORE2'];
            if ($score1 === $score2) {
                return ApiResponse::success(['winner' => null, 'status' => 'Égalité'], 'Match nul');
            } elseif ($score1 > $score2) {
                return ApiResponse::success(['winner' => $match['EQUIPE1'], 'status' => 'Victoire équipe 1'], 'Gagnant déterminé');
            } else {
                return ApiResponse::success(['winner' => $match['EQUIPE2'], 'status' => 'Victoire équipe 2'], 'Gagnant déterminé');
            }
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la détermination du gagnant');
        }
    }
}
?>
