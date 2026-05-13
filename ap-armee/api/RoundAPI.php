<?php
/**
 * API ROUNDS (MANCHES)
 */

require_once __DIR__ . '/../modeles/DAO/MancheDAO.php';
require_once __DIR__ . '/ApiResponse.php';

class RoundAPI
{
    public static function list()
    {
        try {
            $manches = MancheDAO::getAllManches();
            if (empty($manches)) {
                return ApiResponse::success([], 'Aucune manche trouvée');
            }
            return ApiResponse::success($manches, 'Manches récupérées');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des manches');
        }
    }

    public static function listByTournoi($tournoiId)
    {
        try {
            if (empty($tournoiId)) {
                return ApiResponse::unprocessable('ID du tournoi requis');
            }
            $manches = MancheDAO::getManchesByTournoi($tournoiId);
            if (empty($manches)) {
                return ApiResponse::success([], 'Aucune manche pour ce tournoi');
            }
            return ApiResponse::success($manches, 'Manches du tournoi récupérées');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des manches');
        }
    }

    public static function get($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID de la manche requis');
            }
            $manche = MancheDAO::getMancheById($id);
            if (!$manche) {
                return ApiResponse::notFound('Manche non trouvée');
            }
            return ApiResponse::success($manche, 'Manche récupérée');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération de la manche');
        }
    }

    public static function updateScore($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID de la manche requis');
            }
            $score = $data['score'] ?? null;
            if ($score === null || $score === '') {
                return ApiResponse::unprocessable('Score requis');
            }
            $manche = MancheDAO::getMancheById($id);
            if (!$manche) {
                return ApiResponse::notFound('Manche non trouvée');
            }
            $success = MancheDAO::updateMancheScore($id, $score);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors de la mise à jour du score');
            }
            $manche = MancheDAO::getMancheById($id);
            return ApiResponse::success($manche, 'Score mis à jour');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la mise à jour du score');
        }
    }
}
?>
