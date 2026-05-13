<?php
/**
 * ═══════════════════════════════════════════════════════════════════════════════
 * JWT MANAGER - Gestion des jetons JWT (JSON Web Token)
 * ═══════════════════════════════════════════════════════════════════════════════
 * 
 * Classe pour générer et valider les jetons JWT Bearer
 */

class JWTManager {
    private static string $secret = 'your-secret-key-change-in-production';
    private static int $expirationTime = 3600; // 1 heure en secondes
    
    /**
     * Génère un jeton JWT
     * @param array $payload Les données à encoder
     * @return string Le jeton JWT
     */
    public static function generateToken(array $payload): string {
        // Header
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];
        
        // Payload avec timestamp d'expiration
        $payload['iat'] = time();
        $payload['exp'] = time() + self::$expirationTime;
        
        // Encode header et payload en base64
        $headerEncoded = self::base64UrlEncode(json_encode($header));
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));
        
        // Crée la signature
        $signature = self::createSignature($headerEncoded . '.' . $payloadEncoded);
        
        return $headerEncoded . '.' . $payloadEncoded . '.' . $signature;
    }
    
    /**
     * Valide un jeton JWT et retourne son contenu
     * @param string $token Le jeton JWT à valider
     * @return array|null Le payload du token s'il est valide, null sinon
     */
    public static function validateToken(string $token): ?array {
        try {
            // Vérifie le format du token
            $parts = explode('.', $token);
            if (count($parts) !== 3) {
                return null;
            }
            
            $headerEncoded = $parts[0];
            $payloadEncoded = $parts[1];
            $signatureEncoded = $parts[2];
            
            // Vérifie la signature
            $expectedSignature = self::createSignature($headerEncoded . '.' . $payloadEncoded);
            if ($signatureEncoded !== $expectedSignature) {
                return null;
            }
            
            // Décode le payload
            $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);
            
            // Vérifie l'expiration
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                return null;
            }
            
            return $payload;
        } catch (Exception $e) {
            error_log('JWTManager::validateToken error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crée la signature HMAC SHA256
     * @param string $data Les données à signer
     * @return string La signature encodée en base64
     */
    private static function createSignature(string $data): string {
        $signature = hash_hmac('sha256', $data, self::$secret, true);
        return self::base64UrlEncode($signature);
    }
    
    /**
     * Encode une chaîne en base64 URL-safe
     * @param string $data Les données à encoder
     * @return string Les données encodées
     */
    private static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    /**
     * Décode une chaîne base64 URL-safe
     * @param string $data Les données à décoder
     * @return string Les données décodées
     */
    private static function base64UrlDecode(string $data): string {
        $data = strtr($data, '-_', '+/');
        $data .= str_repeat('=', 4 - strlen($data) % 4);
        return base64_decode($data);
    }
    
    /**
     * Extrait le token du header Authorization
     * @return string|null Le token ou null
     */
    public static function getTokenFromHeader(): ?string {
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            return null;
        }
        
        // Format: Bearer <token>
        $authHeader = $headers['Authorization'];
        if (strpos($authHeader, 'Bearer ') !== 0) {
            return null;
        }
        
        return substr($authHeader, 7);
    }

    /**
     * Extrait le token depuis le header Authorization ou la query string ?token=
     * @return string|null Le token ou null
     */
    public static function getTokenFromRequest(): ?string {
        $token = self::getTokenFromHeader();
        if (!empty($token)) {
            return $token;
        }

        if (isset($_GET['token']) && !empty($_GET['token'])) {
            return $_GET['token'];
        }

        return null;
    }
    
    /**
     * Retourne la durée de vie d'un token en secondes
     * @return int Durée de vie en secondes
     */
    public static function getExpirationTime(): int {
        return self::$expirationTime;
    }
}
?>
