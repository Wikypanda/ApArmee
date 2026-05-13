<?php
/**
 * API TOURNOIS - Gestion complete des tournois
 */

require_once __DIR__ . '/../modeles/DAO/TournoiDAO.php';
require_once __DIR__ . '/ApiResponse.php';
require_once __DIR__ . '/../modeles/JWTManager.php';

class TournoiAPI
{
    public static function list()
    {
        try {
            $tournois = TournoiDAO::getAllTournois();
            if (empty($tournois)) {
                return ApiResponse::success([], 'Aucun tournoi trouvé');
            }
            return ApiResponse::success($tournois, 'Tournois récupérés avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération des tournois');
        }
    }

    public static function get($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du tournoi requis');
            }
            $tournoi = TournoiDAO::getTournoiById($id);
            if (!$tournoi) {
                return ApiResponse::notFound('Tournoi non trouvé');
            }
            return ApiResponse::success($tournoi, 'Tournoi récupéré avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération du tournoi');
        }
    }

    public static function create($data)
    {
        try {
            $nomJeu = $data['nomJeu'] ?? $data['nomjeu'] ?? null;
            $nbreInscription = $data['nbreInscription'] ?? $data['nbreinscription'] ?? null;

            if (empty($data['nom']) || empty($nomJeu) || empty($nbreInscription)) {
                return ApiResponse::unprocessable('Nom, Jeu et nombre d\'inscriptions requis');
            }

            if (!is_numeric($nbreInscription) || (int)$nbreInscription < 2) {
                return ApiResponse::unprocessable('Le tournoi doit contenir au minimum 2 équipes');
            }

            $token = JWTManager::getTokenFromRequest();
            $payload = $token ? JWTManager::validateToken($token) : null;
            if (!$payload) {
                return ApiResponse::unauthorized('Token invalide ou expiré');
            }

            $statuts = $data['statuts'] ?? 'Créé';
            $idGagnant = $data['id_gagnant'] ?? null;
            $id = TournoiDAO::createTournoi(
                $data['nom'],
                $nomJeu,
                (int)$nbreInscription,
                $statuts,
                $payload['user_id'] ?? null,
                $idGagnant
            );
            if (!$id) {
                if (empty($payload['user_id'])) {
                    return ApiResponse::unauthorized('Token invalide ou expiré');
                }
                if (empty($idGagnant)) {
                    return ApiResponse::unprocessable('Le champ id_gagnant est requis avec le schéma actuel. Ajoutez une équipe gagnante ou rendez la colonne ID_GAGNANT nullable.');
                }
                return ApiResponse::serverError('Erreur lors de la création du tournoi');
            }
            $tournoi = TournoiDAO::getTournoiById($id);
            return ApiResponse::created($tournoi, 'Tournoi créé avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la création du tournoi');
        }
    }

    public static function update($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du tournoi requis');
            }
            $tournoi = TournoiDAO::getTournoiById($id);
            if (!$tournoi) {
                return ApiResponse::notFound('Tournoi non trouvé');
            }
            $nom = $data['nom'] ?? $tournoi['NOM'];
            $nomJeu = $data['nomJeu'] ?? $tournoi['NOMJEU'];
            $statuts = $data['statuts'] ?? $tournoi['STATUTS'];
            $idGagnant = $data['id_gagnant'] ?? $tournoi['ID_GAGNANT'] ?? null;
            $success = TournoiDAO::updateTournoi($id, $nom, $nomJeu, $statuts, $idGagnant);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors de la mise à jour du tournoi');
            }
            $tournoi = TournoiDAO::getTournoiById($id);
            return ApiResponse::success($tournoi, 'Tournoi mis à jour avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la mise à jour du tournoi');
        }
    }

    public static function delete($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID du tournoi requis');
            }
            $tournoi = TournoiDAO::getTournoiById($id);
            if (!$tournoi) {
                return ApiResponse::notFound('Tournoi non trouvé');
            }
            $success = TournoiDAO::deleteTournoi($id);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors de la suppression du tournoi');
            }
            return ApiResponse::success(null, 'Tournoi supprimé avec succès');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la suppression du tournoi');
        }
    }
}
?>
