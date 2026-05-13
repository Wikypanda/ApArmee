<?php
/**
 * ═══════════════════════════════════════════════════════════════════════════════
 * API AUTHENTIFICATION - Gestion de l'authentification OAuth2
 * ═══════════════════════════════════════════════════════════════════════════════
 */

require_once __DIR__ . '/../modeles/UtilisateurDAO.php';
require_once __DIR__ . '/../modeles/JWTManager.php';
require_once __DIR__ . '/ApiResponse.php';

class AuthAPI
{
    /**
     * POST /api/auth/token - OAuth2 Password Token
     * Obtient un jeton d'accès Bearer en fournissant email et mot de passe
     */
    public static function getToken($data)
    {
        try {
            // Validation des paramètres (accepte username OU email)
            $username = $data['username'] ?? $data['email'] ?? null;
            $password = $data['password'] ?? null;

            if (empty($username) || empty($password)) {
                return ApiResponse::unprocessable('Email et mot de passe requis', [
                    'username' => empty($username) ? 'Email requis' : null,
                    'password' => empty($password) ? 'Mot de passe requis' : null
                ]);
            }

            // Récupère l'utilisateur par email
            $user = UtilisateurDAO::getUserByEmail($username);
            if (!$user) {
                return ApiResponse::unauthorized('Email ou mot de passe incorrect');
            }

            // Vérifie le mot de passe
            $storedPassword = UtilisateurDAO::getPasswordById($user['ID']);
            if (!$storedPassword || !password_verify($password, $storedPassword)) {
                return ApiResponse::unauthorized('Email ou mot de passe incorrect');
            }

            // Génère le jeton JWT
            $payload = [
                'user_id' => $user['ID'],
                'email' => $user['EMAIL'],
                'name' => $user['NAME'] ?? ''
            ];
            $token = JWTManager::generateToken($payload);

            $response = [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => JWTManager::getExpirationTime(),
                'user' => [
                    'id' => $user['ID'],
                    'email' => $user['EMAIL'],
                    'name' => $user['NAME'] ?? ''
                ]
            ];

            return ApiResponse::success($response, 'Authentification réussie');
        } catch (Exception $e) {
            error_log('AuthAPI::getToken error: ' . $e->getMessage());
            return ApiResponse::serverError('Erreur lors de l\'authentification');
        }
    }

    /**
     * POST /api/auth/login - User login
     * Connexion classique avec email et mot de passe
     */
    public static function login($data)
    {
        return self::getToken($data);
    }

    /**
     * POST /api/auth/register - Register a new user
     * Crée un nouveau compte utilisateur
     */
    public static function register($data)
    {
        try {
            // Validation des paramètres
            $email = $data['email'] ?? null;
            $password = $data['password'] ?? null;
            $name = $data['name'] ?? null;

            $errors = [];
            
            if (empty($email)) {
                $errors['email'] = 'Email requis';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Email invalide';
            } elseif (UtilisateurDAO::getUserByEmail($email) !== null) {
                $errors['email'] = 'Cet email est déjà utilisé';
            }

            if (empty($password)) {
                $errors['password'] = 'Mot de passe requis';
            } elseif (strlen($password) < 8) {
                $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères';
            } elseif (strlen($password) > 48) {
                $errors['password'] = 'Le mot de passe ne doit pas dépasser 48 caractères';
            }

            if (!empty($errors)) {
                return ApiResponse::unprocessable('Données invalides', $errors);
            }

            // Crée l'utilisateur
            $userId = uniqid('USER_');
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $result = UtilisateurDAO::createUser($userId, $email, $hashedPassword, $name);
            if (!$result) {
                return ApiResponse::serverError('Erreur lors de la création du compte');
            }

            // Génère le jeton JWT
            $payload = [
                'user_id' => $userId,
                'email' => $email,
                'name' => $name ?? ''
            ];
            $token = JWTManager::generateToken($payload);

            $response = [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => JWTManager::getExpirationTime(),
                'user' => [
                    'id' => $userId,
                    'email' => $email,
                    'name' => $name ?? ''
                ]
            ];

            return ApiResponse::success($response, 'Compte créé avec succès', 201);
        } catch (Exception $e) {
            error_log('AuthAPI::register error: ' . $e->getMessage());
            return ApiResponse::serverError('Erreur serveur');
        }
    }

    /**
     * GET /api/auth/me - Get the current authenticated user
     * Retourne les informations de l'utilisateur connecté
     */
    public static function getCurrentUser()
    {
        try {
            // Récupère le token du header
            $token = JWTManager::getTokenFromRequest();
            if (!$token) {
                return ApiResponse::unauthorized('Token requis');
            }

            // Valide le token
            $payload = JWTManager::validateToken($token);
            if (!$payload) {
                return ApiResponse::unauthorized('Token invalide ou expiré');
            }

            // Récupère les informations de l'utilisateur
            $user = UtilisateurDAO::getUserById($payload['user_id']);
            if (!$user) {
                return ApiResponse::notFound('Utilisateur non trouvé');
            }

            return ApiResponse::success([
                'id' => $user['ID'],
                'email' => $user['EMAIL'],
                'name' => $user['NAME'] ?? ''
            ], 'Utilisateur récupéré avec succès');
        } catch (Exception $e) {
            error_log('AuthAPI::getCurrentUser error: ' . $e->getMessage());
            return ApiResponse::serverError('Erreur lors de la récupération du profil');
        }
    }

    /**
     * Middleware pour vérifier l'authentification
     * @return array|null Le payload du token validé, ou null si invalide
     */
    public static function requireAuth()
    {
        $token = JWTManager::getTokenFromHeader();
        if (!$token) {
            return null;
        }

        $payload = JWTManager::validateToken($token);
        return $payload;
    }
}
?>
