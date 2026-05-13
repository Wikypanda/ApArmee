<?php

require_once __DIR__ . '/../modeles/DAO/MembreDAO.php';
require_once __DIR__ . '/ApiResponse.php';

class MembreAPI
{
    public static function list()
    {
        try {
            $membres = MembreDAO::getAllMembres();
            return ApiResponse::success($membres, 'Liste des membres');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur');
        }
    }

    public static function get($id)
    {
        try {
            $membre = MembreDAO::getMembreById($id);
            if (!$membre) {
                return ApiResponse::notFound('Membre non trouvé');
            }
            return ApiResponse::success($membre);
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur');
        }
    }

    public static function create($data)
    {
        try {
            $pseudo = $data['pseudo'] ?? null;
            $idEquipe = $data['id_equipe'] ?? $data['id_rel_3'] ?? null;

            if (empty($pseudo) || empty($idEquipe)) {
                return ApiResponse::unprocessable('Pseudo et équipe requis');
            }

            $id = MembreDAO::createMembre($pseudo, $idEquipe);
            if (!$id) {
                return ApiResponse::serverError('Erreur création');
            }
            $membre = MembreDAO::getMembreById($id);
            return ApiResponse::created($membre);
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur');
        }
    }

    public static function update($id, $data)
    {
        try {
            $membre = MembreDAO::getMembreById($id);
            if (!$membre) {
                return ApiResponse::notFound('Membre non trouvé');
            }
            $pseudo = $data['pseudo'] ?? $membre['PSEUDO'];
            $idEquipe = $data['id_equipe'] ?? $data['id_rel_3'] ?? $membre['ID_REL_3'];
            $success = MembreDAO::updateMembre($id, $pseudo, $idEquipe);
            if (!$success) {
                return ApiResponse::serverError('Erreur mise à jour');
            }
            $membre = MembreDAO::getMembreById($id);
            return ApiResponse::success($membre);
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur');
        }
    }

    public static function delete($id)
    {
        try {
            $membre = MembreDAO::getMembreById($id);
            if (!$membre) {
                return ApiResponse::notFound('Membre non trouvé');
            }
            $success = MembreDAO::deleteMembre($id);
            if (!$success) {
                return ApiResponse::serverError('Erreur suppression');
            }
            return ApiResponse::success(null, 'Membre supprimé');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur');
        }
    }
}
