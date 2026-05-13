<?php
/**
 * API UTILISATEURS - Profil et mot de passe
 */

require_once __DIR__ . '/../modeles/UtilisateurDAO.php';
require_once __DIR__ . '/../modeles/JWTManager.php';
require_once __DIR__ . '/ApiResponse.php';

class UserAPI
{
    private static function getAuthenticatedPayload()
    {
        $token = JWTManager::getTokenFromRequest();
        return $token ? JWTManager::validateToken($token) : null;
    }

    private static function ensureOwner(string $userId)
    {
        $payload = self::getAuthenticatedPayload();
        if (!$payload) {
            return [false, ApiResponse::unauthorized('Token invalide ou expiré')];
        }

        if (($payload['user_id'] ?? null) !== $userId) {
            return [false, ApiResponse::forbidden('Accès interdit')];
        }

        return [true, $payload];
    }

    public static function get($id)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID utilisateur requis');
            }
            $user = UtilisateurDAO::getUserById($id);
            if (!$user) {
                return ApiResponse::notFound('Utilisateur non trouvé');
            }
            return ApiResponse::success($user, 'Utilisateur récupéré');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la récupération de l\'utilisateur');
        }
    }

    public static function update($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID utilisateur requis');
            }

            [$ok, $payloadOrResponse] = self::ensureOwner($id);
            if (!$ok) {
                return $payloadOrResponse;
            }

            $email = $data['email'] ?? null;
            $name = $data['name'] ?? null;

            if ($email === null && $name === null) {
                return ApiResponse::unprocessable('Aucune donnée à mettre à jour');
            }

            $success = UtilisateurDAO::updateUser($id, $email, $name);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors de la mise à jour du profil');
            }

            $user = UtilisateurDAO::getUserById($id);
            return ApiResponse::success($user, 'Profil mis à jour');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors de la mise à jour du profil');
        }
    }

    public static function updatePassword($id, $data)
    {
        try {
            if (empty($id)) {
                return ApiResponse::unprocessable('ID utilisateur requis');
            }

            [$ok, $payloadOrResponse] = self::ensureOwner($id);
            if (!$ok) {
                return $payloadOrResponse;
            }

            $currentPassword = $data['current_password'] ?? null;
            $newPassword = $data['new_password'] ?? null;

            if (empty($currentPassword) || empty($newPassword)) {
                return ApiResponse::unprocessable('Mot de passe actuel et nouveau requis');
            }

            $storedPassword = UtilisateurDAO::getPasswordById($id);
            if (!$storedPassword || !password_verify($currentPassword, $storedPassword)) {
                return ApiResponse::unauthorized('Mot de passe actuel incorrect');
            }

            $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
            $success = UtilisateurDAO::updatePassword($id, $hashed);
            if (!$success) {
                return ApiResponse::serverError('Erreur lors du changement de mot de passe');
            }

            return ApiResponse::success(null, 'Mot de passe mis à jour');
        } catch (Exception $e) {
            return ApiResponse::serverError('Erreur lors du changement de mot de passe');
        }
    }
}
?>
