<?php
/**
 * Fichier: src/Models/Cart.php
 * Modèle pour la table cart
 */

namespace Senshop\Models;

class Cart {
    private $db;
    private $table = 'cart';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Ajoute un article au panier
     */
    public function add($userId, $productId, $quantity = 1) {
        $sql = "INSERT INTO {$this->table} (user_id, product_id, quantity) 
                VALUES (:user_id, :product_id, :quantity)";
        
        return $this->db->query($sql, [
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }
    
    /**
     * Récupère le panier d'un utilisateur
     */
    public function getByUserId($userId) {
        return $this->db->fetchAll(
            "SELECT c.*, p.name, p.price, p.image_url, p.stock_quantity 
             FROM {$this->table} c
             JOIN products p ON c.product_id = p.id
             WHERE c.user_id = :user_id",
            ['user_id' => $userId]
        );
    }
    
    /**
     * Recherche un article dans le panier
     */
    public function findByUserAndProduct($userId, $productId) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} 
             WHERE user_id = :user_id AND product_id = :product_id",
            ['user_id' => $userId, 'product_id' => $productId]
        );
    }
    
    /**
     * Récupère un article par son ID
     */
    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Met à jour la quantité
     */
    public function updateQuantity($id, $quantity) {
        return $this->db->query(
            "UPDATE {$this->table} SET quantity = :quantity WHERE id = :id",
            ['quantity' => $quantity, 'id' => $id]
        );
    }
    
    /**
     * Supprime un article du panier
     */
    public function remove($id) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Vide le panier d'un utilisateur
     */
    public function clear($userId) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE user_id = :user_id",
            ['user_id' => $userId]
        );
    }
    
    /**
     * Calcule le total du panier
     */
    public function getTotal($userId) {
        $result = $this->db->fetchOne(
            "SELECT SUM(c.quantity * p.price) as total 
             FROM {$this->table} c
             JOIN products p ON c.product_id = p.id
             WHERE c.user_id = :user_id",
            ['user_id' => $userId]
        );
        return $result['total'] ?? 0;
    }
}