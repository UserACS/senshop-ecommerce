<?php
/**
 * Fichier: src/Models/OrderItem.php
 * Modèle pour la table order_items
 */

namespace Senshop\Models;

class OrderItem {
    private $db;
    private $table = 'order_items';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Ajoute un article à une commande
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (order_id, product_id, quantity, unit_price, total_price) 
                VALUES (:order_id, :product_id, :quantity, :unit_price, :total_price)";
        
        return $this->db->query($sql, [
            'order_id' => $data['order_id'],
            'product_id' => $data['product_id'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price'],
            'total_price' => $data['total_price']
        ]);
    }
    
    /**
     * Récupère les articles d'une commande
     */
    public function getByOrderId($orderId) {
        return $this->db->fetchAll(
            "SELECT oi.*, p.name, p.image_url 
             FROM {$this->table} oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = :order_id",
            ['order_id' => $orderId]
        );
    }
}