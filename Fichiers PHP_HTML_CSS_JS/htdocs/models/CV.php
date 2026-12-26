<?php
/**
 * Modèle CV - Gère les opérations sur les CV
 */

class CV {
    
    /**
     * Crée un nouveau CV
     * @param int $userId ID de l'utilisateur
     * @param string $titre Titre du CV
     * @param string $description Contenu du CV
     * @return int ID du CV créé
     */
    public static function create($userId, $titre, $description) {
        try {
            if (empty($titre) || empty($description)) {
                throw new Exception("Le titre et la description sont obligatoires");
            }

            $db = DB::connect();
            $stmt = $db->prepare("
                INSERT INTO cvs(user_id, titre, description, statut, visible, date_creation) 
                VALUES(?, ?, ?, 'brouillon', 0, NOW())
            ");
            
            $stmt->execute([
                $userId,
                trim($titre),
                trim($description)
            ]);

            return $db->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la création du CV: " . $e->getMessage());
        }
    }

    /**
     * Récupère tous les CV publics
     * @return array
     */
    public static function getPublic() {
        try {
            $db = DB::connect();
            $stmt = $db->prepare("
                SELECT cvs.*, users.nom, users.prenom 
                FROM cvs 
                JOIN users ON cvs.user_id = users.id 
                WHERE cvs.visible = 1 
                ORDER BY cvs.date_creation DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la récupération des CV publics: " . $e->getMessage());
        }
    }

    /**
     * Récupère un CV par son ID
     * @param int $id ID du CV
     * @return array|null
     */
    public static function getById($id) {
        try {
            $db = DB::connect();
            $stmt = $db->prepare("
                SELECT cvs.*, users.nom, users.prenom 
                FROM cvs 
                JOIN users ON cvs.user_id = users.id 
                WHERE cvs.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la récupération du CV: " . $e->getMessage());
        }
    }

    /**
     * Récupère tous les CV d'un utilisateur
     * @param int $userId ID de l'utilisateur
     * @return array
     */
    public static function getByUser($userId) {
        try {
            $db = DB::connect();
            $stmt = $db->prepare("
                SELECT * FROM cvs 
                WHERE user_id = ? 
                ORDER BY date_creation DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la récupération des CV: " . $e->getMessage());
        }
    }

    
    
/**
 * Met à jour un CV
 * @param int $id ID du CV
 * @param array $data Données à mettre à jour
 * @return bool
 */
public static function update($id, $data) {
    try {
        $db = DB::connect(); // doit retourner PDO
        
        $updates = [];
        $params = [];
        
        if (isset($data['titre']) && trim($data['titre']) !== '') {
            $updates[] = "titre = ?";
            $params[] = trim($data['titre']);
        }
        
        if (isset($data['description']) && trim($data['description']) !== '') {
            $updates[] = "description = ?";
            $params[] = trim($data['description']);
        }
        
        if (isset($data['visible'])) {
            $updates[] = "visible = ?";
            $params[] = (int)$data['visible'];
            
            // Mise à jour statut liée
            if ((int)$data['visible'] === 1) {
                $updates[] = "statut = ?";
                $params[] = 'publie';
            } else {
                $updates[] = "statut = ?";
                $params[] = 'brouillon';
            }
        }
        
        if (empty($updates)) {
            throw new Exception("Aucune donnée valide à mettre à jour.");
        }
        
        $params[] = (int)$id;
        $sql = "UPDATE cvs SET " . implode(", ", $updates) . " WHERE id = ?";
        
        $stmt = $db->prepare($sql);
        
        if(!$stmt->execute($params)){
            throw new Exception("Échec SQL UPDATE.");
        }
        
        return true;

    } catch (Exception $e) {
        throw new Exception("Erreur lors de la mise à jour du CV : " . $e->getMessage());
    }
}

    /**
     * Publie un CV (le rend visible)
     * @param int $id ID du CV
     * @param int $userId ID de l'utilisateur (pour vérifier qu'il en est le propriétaire)
     * @return bool
     */
    public static function publish($id, $userId) {
        try {
            $db = DB::connect();
            
            // Vérifier que l'utilisateur est le propriétaire
            $stmt = $db->prepare("SELECT user_id FROM cvs WHERE id = ?");
            $stmt->execute([$id]);
            $cv = $stmt->fetch();
            
            if (!$cv || $cv['user_id'] != $userId) {
                throw new Exception("Vous n'avez pas le droit de modifier ce CV");
            }
            
            $stmt = $db->prepare("UPDATE cvs SET visible = 1, statut = 'publie' WHERE id = ?");
            $stmt->execute([$id]);
            
            return true;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la publication du CV: " . $e->getMessage());
        }
    }

    /**
     * Supprime un CV
     * @param int $id ID du CV
     * @param int $userId ID de l'utilisateur
     * @return bool
     */
    public static function delete($id, $userId) {
        try {
            $db = DB::connect();
            
            // Vérifier que l'utilisateur est le propriétaire
            $stmt = $db->prepare("SELECT user_id FROM cvs WHERE id = ?");
            $stmt->execute([$id]);
            $cv = $stmt->fetch();
            
            if (!$cv || $cv['user_id'] != $userId) {
                throw new Exception("Vous n'avez pas le droit de supprimer ce CV");
            }
            
            $stmt = $db->prepare("DELETE FROM cvs WHERE id = ?");
            $stmt->execute([$id]);
            
            return true;
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la suppression du CV: " . $e->getMessage());
        }
    }

    /**
     * Compte le nombre de CV d'un utilisateur
     * @param int $userId ID de l'utilisateur
     * @return int
     */
    public static function countByUser($userId) {
        try {
            $db = DB::connect();
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM cvs WHERE user_id = ?");
            $stmt->execute([$userId]);
            $result = $stmt->fetch();
            return $result['count'] ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Récupère les statistiques des CV publics
     * @return array
     */
    public static function getStatistics() {
        try {
            $db = DB::connect();
            
            $stats = [];
            
            // Total CV publics
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM cvs WHERE visible = 1");
            $stmt->execute();
            $stats['total_public'] = $stmt->fetch()['count'];
            
            // Total CV en brouillon
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM cvs WHERE visible = 0");
            $stmt->execute();
            $stats['total_draft'] = $stmt->fetch()['count'];
            
            // Total utilisateurs
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM users");
            $stmt->execute();
            $stats['total_users'] = $stmt->fetch()['count'];
            
            return $stats;
        } catch (Exception $e) {
            return [];
        }
    }
}
?>