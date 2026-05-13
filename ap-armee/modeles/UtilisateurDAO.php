<?php
require_once __DIR__ . '/DAO/DBConnex.php';

class UtilisateurDAO {
    
    /**
     * Récupère un utilisateur par email
     * @param string $email L'email de l'utilisateur
     * @return array|null Les détails de l'utilisateur ou null
     */
    public static function getUserByEmail($email) {
        if (empty($email)) {
            return null;
        }

        try {
            $sql = "SELECT ID, EMAIL, NAME FROM user WHERE EMAIL = :email LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result;
        } catch (Exception $e) {
            error_log('UtilisateurDAO::getUserByEmail error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Récupère un utilisateur par ID
     * @param string $id L'ID de l'utilisateur
     * @return array|null Les détails de l'utilisateur ou null
     */
    public static function getUserById($id) {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT ID, EMAIL, NAME FROM user WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result;
        } catch (Exception $e) {
            error_log('UtilisateurDAO::getUserById error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Crée un nouvel utilisateur
     * @param string $id ID de l'utilisateur
     * @param string $email Email de l'utilisateur
     * @param string $password Mot de passe (hashé)
     * @param string|null $name Nom de l'utilisateur (optionnel)
     * @return bool True si succès, false sinon
     */
    public static function createUser($id, $email, $password, $name = null) {
        if (empty($id) || empty($email) || empty($password)) {
            return false;
        }

        try {
            // Vérifie que l'email n'existe pas déjà
            if (self::getUserByEmail($email) !== null) {
                error_log('UtilisateurDAO::createUser error: Email already exists');
                return false;
            }

            $sql = "INSERT INTO user (ID, EMAIL, NAME, PASSWORD) VALUES (:id, :email, :name, :password)";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':name', $name ?? '');
            $stmt->bindValue(':password', $password); // Le password doit déjà être hashé
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('UtilisateurDAO::createUser error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Met à jour les détails d'un utilisateur
     * @param string $id ID de l'utilisateur
     * @param string|null $email Nouvel email (optionnel)
     * @param string|null $name Nouveau nom (optionnel)
     * @return bool True si succès, false sinon
     */
    public static function updateUser($id, $email = null, $name = null) {
        if (empty($id)) {
            return false;
        }

        try {
            $updates = [];
            $params = [':id' => $id];

            if ($email !== null) {
                // Vérifie que le nouvel email n'existe pas déjà
                $existing = self::getUserByEmail($email);
                if ($existing !== null && $existing['ID'] !== $id) {
                    return false;
                }
                $updates[] = "EMAIL = :email";
                $params[':email'] = $email;
            }

            if ($name !== null) {
                $updates[] = "NAME = :name";
                $params[':name'] = $name;
            }

            if (empty($updates)) {
                return false;
            }

            $sql = "UPDATE user SET " . implode(", ", $updates) . " WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('UtilisateurDAO::updateUser error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Met à jour le mot de passe d'un utilisateur
     * @param string $id ID de l'utilisateur
     * @param string $hashedPassword Mot de passe hashé
     * @return bool True si succès, false sinon
     */
    public static function updatePassword($id, $hashedPassword) {
        if (empty($id) || empty($hashedPassword)) {
            return false;
        }

        try {
            $sql = "UPDATE user SET PASSWORD = :password WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->bindValue(':password', $hashedPassword);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('UtilisateurDAO::updatePassword error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère le mot de passe d'un utilisateur pour vérification
     * @param string $id ID de l'utilisateur
     * @return string|null Le mot de passe hashé ou null
     */
    public static function getPasswordById($id) {
        if (empty($id)) {
            return null;
        }

        try {
            $sql = "SELECT PASSWORD FROM user WHERE ID = :id LIMIT 1";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($result === false) ? null : $result['PASSWORD'];
        } catch (Exception $e) {
            error_log('UtilisateurDAO::getPasswordById error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Supprime un utilisateur
     * @param string $id ID de l'utilisateur
     * @return bool True si succès, false sinon
     */
    public static function deleteUser($id) {
        if (empty($id)) {
            return false;
        }

        try {
            $sql = "DELETE FROM user WHERE ID = :id";
            $stmt = DBConnex::getInstance()->prepare($sql);
            $stmt->bindValue(':id', $id);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('UtilisateurDAO::deleteUser error: ' . $e->getMessage());
            return false;
        }
    }
}
?>
