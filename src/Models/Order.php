<?php
/**
 * Fichier: src/Models/Order.php
 * Modèle pour la table orders
 */

namespace Senshop\Models;

class Order {
    private $db;
    private $table = 'orders';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Crée une commande
     */
    public function create($data) {
        $orderNumber = $this->generateOrderNumber();
        
        $sql = "INSERT INTO {$this->table} (user_id, order_number, total_amount, shipping_fee, 
                discount_amount, coupon_code, status, payment_method, payment_status, shipping_address, delivery_notes) 
                VALUES (:user_id, :order_number, :total_amount, :shipping_fee, :discount_amount, 
                :coupon_code, :status, :payment_method, :payment_status, :shipping_address, :delivery_notes)";
        
        $this->db->query($sql, [
            'user_id' => $data['user_id'],
            'order_number' => $orderNumber,
            'total_amount' => $data['total_amount'],
            'shipping_fee' => $data['shipping_fee'] ?? 0,
            'discount_amount' => $data['discount_amount'] ?? 0,
            'coupon_code' => $data['coupon_code'] ?? null,
            'status' => $data['status'] ?? 'pending',
            'payment_method' => $data['payment_method'],
            'payment_status' => 'pending',
            'shipping_address' => $data['shipping_address'],
            'delivery_notes' => $data['delivery_notes'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Génère un numéro de commande unique
     */
    private function generateOrderNumber() {
        $prefix = 'SEN';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return $prefix . $date . $random;
    }
    
    /**
     * Récupère une commande par son ID
     */
    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT o.*, u.full_name, u.email, u.phone 
             FROM {$this->table} o
             JOIN users u ON o.user_id = u.id
             WHERE o.id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Récupère les commandes d'un utilisateur
     */
    public function getByUserId($userId, $page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} 
             WHERE user_id = :user_id 
             ORDER BY created_at DESC 
             LIMIT :limit OFFSET :offset",
            [
                'user_id' => $userId,
                'limit' => $limit,
                'offset' => $offset
            ]
        );
    }
    
    /**
     * Récupère toutes les commandes (admin)
     */
    public function getAll($page = 1, $limit = ITEMS_PER_PAGE, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = "o.status = :status";
            $params['status'] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(o.order_number LIKE :search OR u.email LIKE :search OR u.full_name LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }
        
        if (!empty($filters['date_from'])) {
            $where[] = "o.created_at >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $where[] = "o.created_at <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $sql = "SELECT o.*, u.full_name, u.email, u.phone 
                FROM {$this->table} o
                JOIN users u ON o.user_id = u.id
                {$whereClause}
                ORDER BY o.created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Met à jour une commande
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        $allowedFields = ['status', 'payment_status', 'shipping_address', 'delivery_notes', 'shipping_fee', 'discount_amount'];
        
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }
    
    /**
     * Met à jour le statut de paiement
     */
    public function updatePaymentStatus($id, $status) {
        return $this->db->query(
            "UPDATE {$this->table} SET payment_status = :status WHERE id = :id",
            ['status' => $status, 'id' => $id]
        );
    }
    
    /**
     * Compte les commandes
     */
    public function count($filters = []) {
        $where = [];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = "status = :status";
            $params['status'] = $filters['status'];
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as total FROM {$this->table} {$whereClause}",
            $params
        );
        return $result['total'] ?? 0;
    }
    
    /**
     * Récupère les statistiques de commandes
     */
    public function getStats() {
        return $this->db->fetchOne(
            "SELECT 
                COUNT(*) as total_orders,
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as avg_order_value,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders,
                COUNT(CASE WHEN status = 'processing' THEN 1 END) as processing_orders,
                COUNT(CASE WHEN status = 'shipped' THEN 1 END) as shipped_orders,
                COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_orders
             FROM {$this->table}"
        );
    }
    
    /**
     * Récupère les commandes du jour
     */
    public function getTodayOrders() {
        return $this->db->fetchAll(
            "SELECT o.*, u.full_name, u.phone 
             FROM {$this->table} o
             JOIN users u ON o.user_id = u.id
             WHERE DATE(o.created_at) = CURDATE()
             ORDER BY o.created_at DESC"
        );
    }
}