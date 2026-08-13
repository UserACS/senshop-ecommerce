<?php
/**
 * Fichier: src/Models/Review.php
 * Modèle pour la table reviews
 */

namespace Senshop\Models;

class Review {
    private $db;
    private $table = 'reviews';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Crée un avis
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (user_id, product_id, rating, comment) 
                VALUES (:user_id, :product_id, :rating, :comment)";
        
        return $this->db->query($sql, [
            'user_id' => $data['user_id'],
            'product_id' => $data['product_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null
        ]);
    }
    
    /**
     * Récupère les avis d'un produit
     */
    public function getByProductId($productId, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        
        return $this->db->fetchAll(
            "SELECT r.*, u.full_name 
             FROM {$this->table} r
             JOIN users u ON r.user_id = u.id
             WHERE r.product_id = :product_id
             ORDER BY r.created_at DESC
             LIMIT :limit OFFSET :offset",
            [
                'product_id' => $productId,
                'limit' => $limit,
                'offset' => $offset
            ]
        );
    }
    
    /**
     * Récupère la note moyenne d'un produit
     */
    public function getAverageRating($productId) {
        $result = $this->db->fetchOne(
            "SELECT AVG(rating) as average, COUNT(*) as total 
             FROM {$this->table} 
             WHERE product_id = :product_id",
            ['product_id' => $productId]
        );
        return $result;
    }
    
    /**
     * Vérifie si l'utilisateur a déjà noté un produit
     */
    public function hasUserReviewed($userId, $productId) {
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count 
             FROM {$this->table} 
             WHERE user_id = :user_id AND product_id = :product_id",
            ['user_id' => $userId, 'product_id' => $productId]
        );
        return ($result['count'] ?? 0) > 0;
    }
    
    /**
     * Met à jour un avis
     */
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET rating = :rating, comment = :comment WHERE id = :id";
        return $this->db->query($sql, [
            'id' => $id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null
        ]);
    }
    
    /**
     * Supprime un avis
     */
    public function delete($id) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
}