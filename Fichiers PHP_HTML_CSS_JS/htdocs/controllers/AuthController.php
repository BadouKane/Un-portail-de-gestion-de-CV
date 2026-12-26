<?php
/**
 * Contrôleur d'authentification - Gère login et register
 */

class AuthController {
    
    /**
     * Enregistre un nouvel utilisateur
     * @param array $data Données du formulaire (nom, prenom, email, password)
     * @return bool
     */
    public static function register($data) {
        try {
            // Valider les données
            if (empty($data['nom']) || empty($data['prenom']) || empty($data['email']) || empty($data['password'])) {
                throw new Exception("Tous les champs sont obligatoires");
            }

            if (strlen($data['password']) < 6) {
                throw new Exception("Le mot de passe doit contenir au moins 6 caractères");
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Format d'email invalide");
            }

            // Vérifier si l'email existe déjà
            $db = DB::connect();
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$data['email']]);
            if ($stmt->fetch()) {
                throw new Exception("Cet email est déjà enregistré");
            }

            // Insérer l'utilisateur
            $stmt = $db->prepare("
                INSERT INTO users(nom, prenom, email, password, role, date_creation) 
                VALUES(?, ?, ?, ?, 'user', NOW())
            ");
            
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 10]);
            
            $stmt->execute([
                trim($data['nom']),
                trim($data['prenom']),
                trim($data['email']),
                $hashedPassword
            ]);

            return true;
        } catch (Exception $e) {
            throw new Exception("Erreur d'inscription: " . $e->getMessage());
        }
    }

    /**
     * Authentifie un utilisateur
     * @param string $email Email de l'utilisateur
     * @param string $password Mot de passe
     * @return bool
     */
    public static function login($email, $password) {
        try {
            if (empty($email) || empty($password)) {
                throw new Exception("Email et mot de passe requis");
            }

            $db = DB::connect();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([trim($email)]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                // Enregistrer la connexion
                self::logActivity($user['id'], 'login');
                return true;
            }

            throw new Exception("Email ou mot de passe incorrect");
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Récupère les données d'un utilisateur par son ID
     * @param int $id ID de l'utilisateur
     * @return array|null
     */
    public static function getUserById($id) {
        $db = DB::connect();
        $stmt = $db->prepare("SELECT id, nom, prenom, email, role, date_creation FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Met à jour le profil d'un utilisateur
     * @param int $id ID de l'utilisateur
     * @param array $data Données à mettre à jour
     * @return bool
     */
    public static function updateProfile($id, $data) {
        try {
            $db = DB::connect();
            
            if (!empty($data['nom']) && !empty($data['prenom'])) {
                $stmt = $db->prepare("UPDATE users SET nom = ?, prenom = ? WHERE id = ?");
                $stmt->execute([trim($data['nom']), trim($data['prenom']), $id]);
                return true;
            }

            return false;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la mise à jour: " . $e->getMessage());
        }
    }

    /**
     * Enregistre une activité utilisateur
     * @param int $userId ID de l'utilisateur
     * @param string $action Action effectuée
     */
    private static function logActivity($userId, $action) {
        try {
            $db = DB::connect();
            $stmt = $db->prepare("
                INSERT INTO activity_logs(user_id, action, ip_address, created_at) 
                VALUES(?, ?, ?, NOW())
            ");
            $stmt->execute([$userId, $action, $_SERVER['REMOTE_ADDR'] ?? '']);
        } catch (Exception $e) {
            // Silencieusement ignorer les erreurs de log
        }
    }

    /**
     * Vérifie si un utilisateur est authentifié
     * @return bool
     */
    public static function isAuthenticated() {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }

    /**
     * Récupère l'utilisateur actuellement connecté
     * @return array|null
     */
    public static function getCurrentUser() {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Déconnecte l'utilisateur
     */
    public static function logout() {
        if (isset($_SESSION['user'])) {
            self::logActivity($_SESSION['user']['id'], 'logout');
        }
        session_destroy();
    }
}
?>