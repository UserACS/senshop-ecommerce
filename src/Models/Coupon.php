<?php
/**
 * Fichier: src/Models/Coupon.php
 * Modèle pour la table coupons
 * CORRIGÉ: ajout de la méthode count() manquante
 */

namespace Senshop\Models;

class Coupon {
    private $db;
    private $table = 'coupons';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Crée un coupon
     */
    public function create($data) {
        $data['code'] = strtoupper($data['code']);
        
        $sql = "INSERT INTO {$this->table} (code, discount_type, discount_value, min_order_amount, max_discount, start_date, end_date, usage_limit) 
                VALUES (:code, :discount_type, :discount_value, :min_order_amount, :max_discount, :start_date, :end_date, :usage_limit)";
        
        return $this->db->query($sql, [
            'code'             => $data['code'],
            'discount_type'    => $data['discount_type'],
            'discount_value'   => $data['discount_value'],
            'min_order_amount' => $data['min_order_amount'] ?? 0,
            'max_discount'     => $data['max_discount'] ?? null,
            'start_date'       => $data['start_date'] ?? date('Y-m-d H:i:s'),
            'end_date'         => $data['end_date'] ?? null,
            'usage_limit'      => $data['usage_limit'] ?? null
        ]);
    }
    
    /**
     * Vérifie la validité d'un coupon
     */
    public function validate($code, $orderAmount = 0) {
        $code = strtoupper($code);
        
        $coupon = $this->db->fetchOne(
            "SELECT * FROM {$this->table} 
             WHERE code = :code AND is_active = 1
             AND (start_date <= NOW() OR start_date IS NULL)
             AND (end_date >= NOW() OR end_date IS NULL)
             AND (usage_limit IS NULL OR used_count < usage_limit)",
            ['code' => $code]
        );
        
        if (!$coupon) {
            return null;
        }
        
        if ($orderAmount < $coupon['min_order_amount']) {
            return null;
        }
        
        return $coupon;
    }
    
    /**
     * Calcule la réduction
     */
    public function calculateDiscount($coupon, $amount) {
        if ($coupon['discount_type'] === 'percentage') {
            $discount = $amount * ($coupon['discount_value'] / 100);
            if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
                $discount = $coupon['max_discount'];
            }
            return $discount;
        } else {
            return min($coupon['discount_value'], $amount);
        }
    }
    
    /**
     * Récupère tous les coupons avec pagination
     */
    public function getAll($page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;
        
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Compte le nombre total de coupons
     * AJOUTÉ: méthode manquante appelée par CouponController::index()
     */
    public function count() {
        $result = $this->db->fetchOne("SELECT COUNT(*) as total FROM {$this->table}");
        return $result['total'] ?? 0;
    }
    
    /**
     * Récupère un coupon par son code
     */
    public function findByCode($code) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE code = :code",
            ['code' => strtoupper($code)]
        );
    }
    
    /**
     * Récupère un coupon par son ID
     */
    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Met à jour un coupon
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        $allowedFields = ['code', 'discount_type', 'discount_value', 'min_order_amount', 'max_discount', 'start_date', 'end_date', 'usage_limit', 'is_active'];
        
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                if ($field === 'code') {
                    $data[$field] = strtoupper($data[$field]);
                }
                $fields[]      = "$field = :$field";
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
     * Incrémente le compteur d'utilisation
     */
    public function incrementUsage($id) {
        return $this->db->query(
            "UPDATE {$this->table} SET used_count = used_count + 1 WHERE id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Supprime un coupon
     */
    public function delete($id) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
}