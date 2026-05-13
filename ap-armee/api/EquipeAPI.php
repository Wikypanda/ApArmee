<?php
/**
 * API EQUIPES - Gestion complete des equipes
 */

require_once __DIR__ . '/../modeles/DAO/EquipeDAO.php';
require_once __DIR__ . '/ApiResponse.php';

class EquipeAPI
{
    public static function list()
    {
        try {
            $equipes = EquipeDAO::getAllEquipes();
            if (empty($equipes)) {
                return ApiResponse::success([], 'Aucune équipe trouvée');
            }
            return ApiResponse::success($equipes, 'Équipes récupérées avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des équipes');
        }
    }

    public static function get($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID de l\'équipe requis');
            }
            $equipe = EquipeDAO::getEquipeById($id);
            if (!$equipe) {
                return ApiResponse::notFound('Équipe non trouvée');
            }
            return ApiResponse::success($equipe, 'Équipe récupérée avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération de l\'équipe');
        }
    }

    public static function create($data)
    {
        try {
            if (empty($data['nom'])) {
                return ApiResponse::unprocessable('Nom requis');
            }
            $points = $data['points'] ?? 0;
            $image = $data['image'] ?? null;

            $equipe = EquipeDAO::createEquipe($data['nom'], $points, $image);
            if (!$equipe || empty($equipe['ID'])) {
                return ApiResponse::serverError('Erreur lors de la création de l\'équipe');
            }

            $tournoi = $data['tournoi'] ?? $data['id_tournoi'] ?? null;
            if (!empty($tournoi)) {
                EquipeDAO::addEquipeToTournoi($equipe['ID'], $tournoi);
            }

            return ApiResponse::created($equipe, 'Équipe créée avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la création de l\'équipe');
        }
    }

    public static function update($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID de l\'équipe requis');
            }
            $equipe = EquipeDAO::getEquipeById($id);
            if (!$equipe) {
                return ApiResponse::notFound('Équipe non trouvée');
            }
            $nom = $data['nom'] ?? $equipe['NOM'];
            $points = $data['points'] ?? $equipe['POINTS'];
            $image = $data['image'] ?? $equipe['IMAGE'];
            $updated = EquipeDAO::updateEquipe($id, $nom, $points, $image);
            if (!$updated) {
                return ApiResponse::serverError('Erreur lors de la mise à jour de l\'équipe');
            }
            return ApiResponse::success($updated, 'Équipe mise à jour avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la mise à jour de l\'équipe');
        }
    }

    public static function delete($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID de l\'équipe requis');
            }
            $equipe = EquipeDAO::getEquipeById($id);
            if (!$equipe) {
                return ApiResponse::notFound('Équipe non trouvée');
            }
            $result = EquipeDAO::deleteEquipe($id);
            if ($result === true) {
                return ApiResponse::success(null, 'Équipe supprimée avec succès');
            }
            // Si result est une string, c'est un message d'erreur
            return ApiResponse::error($result, 400);
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la suppression de l\'équipe');
        }
    }

    public static function addPoints($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID de l\'équipe requis');
            }
            if (!isset($data['points'])) {
                return ApiResponse::unprocessable('Nombre de points requis');
            }
            $equipe = EquipeDAO::getEquipeById($id);
            if (!$equipe) {
                return ApiResponse::notFound('Équipe non trouvée');
            }
            $updated = EquipeDAO::addPoints($id, (int)$data['points']);
            if (!$updated) {
                return ApiResponse::serverError('Erreur lors de la mise à jour des points');
            }
            return ApiResponse::success($updated, 'Points ajoutés avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de l\'ajout de points');
        }
    }

    public static function listByTournoi($tournoiId)
    {
        try {
            if (empty($tournoiId)) {
                return ApiResponse::unprocessable('ID du tournoi requis');
            }
            $equipes = EquipeDAO::getEquipesByTournoi($tournoiId);
            if (empty($equipes)) {
                return ApiResponse::success([], 'Aucune équipe pour ce tournoi');
            }
            return ApiResponse::success($equipes, 'Équipes du tournoi récupérées');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des équipes');
        }
    }
}
?>
