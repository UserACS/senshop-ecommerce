<?php
/**
 * Fichier: src/Models/LoyaltyPoint.php
 * Modèle pour la table loyalty_points
 */

namespace Senshop\Models;

class LoyaltyPoint {
    private $db;
    private $table = 'loyalty_points';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Ajoute des points de fidélité
     */
    public function addPoints($userId, $points, $source, $referenceId = null) {
        $sql = "INSERT INTO {$this->table} (user_id, points, source, reference_id) 
                VALUES (:user_id, :points, :source, :reference_id)";
        
        $result = $this->db->query($sql, [
            'user_id' => $userId,
            'points' => $points,
            'source' => $source,
            'reference_id' => $referenceId
        ]);
        
        // Mettre à jour le total des points de l'utilisateur
        if ($result) {
            $this->updateUserTotalPoints($userId);
        }
        
        return $result;
    }
    
    /**
     * Met à jour le total des points de l'utilisateur
     */
    public function updateUserTotalPoints($userId) {
        $result = $this->db->fetchOne(
            "SELECT SUM(points) as total FROM {$this->table} WHERE user_id = :user_id",
            ['user_id' => $userId]
        );
        
        $total = $result['total'] ?? 0;
        
        $this->db->query(
            "UPDATE users SET points = :points WHERE id = :id",
            ['points' => $total, 'id' => $userId]
        );
        
        return $total;
    }
    
    /**
     * Récupère l'historique des points d'un utilisateur
     */
    public function getHistory($userId, $page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} 
             WHERE user_id = :user_id 
             ORDER BY created_at DESC 
             LIMIT :limit OFFSET :offset",
            ['user_id' => $userId, 'limit' => $limit, 'offset' => $offset]
        );
    }
    
    /**
     * Calcule les points pour un achat
     */
    public function calculatePointsForPurchase($amount) {
        // 1 point pour 1000 FCFA dépensés
        return floor($amount / 1000);
    }
}