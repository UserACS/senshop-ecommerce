<?php
/**
 * Fichier: src/Models/Product.php
 * Modèle pour la table products
 */

namespace Senshop\Models;

class Product {
    private $db;
    private $table = 'products';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Crée un nouveau produit
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (category_id, name, description, price, stock_quantity, image_url, is_active) 
                VALUES (:category_id, :name, :description, :price, :stock_quantity, :image_url, :is_active)";
        
        return $this->db->query($sql, [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock_quantity' => $data['stock_quantity'] ?? 0,
            'image_url' => $data['image_url'] ?? null,
            'is_active' => $data['is_active'] ?? 1
        ]);
    }
    
    /**
     * Récupère tous les produits avec pagination
     */
    public function getAll($page = 1, $limit = ITEMS_PER_PAGE, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (!empty($filters['category_id'])) {
            $where[] = "category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(name LIKE :search OR description LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }
        
        if (!empty($filters['min_price'])) {
            $where[] = "price >= :min_price";
            $params['min_price'] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $where[] = "price <= :max_price";
            $params['max_price'] = $filters['max_price'];
        }
        
        if (!empty($filters['in_stock']) && $filters['in_stock'] == 1) {
            $where[] = "stock_quantity > 0";
        }
        
        if (!empty($filters['is_active'])) {
            $where[] = "is_active = :is_active";
            $params['is_active'] = $filters['is_active'];
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                {$whereClause}
                ORDER BY p.created_at DESC 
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
     * Récupère un produit par son ID
     */
    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT p.*, c.name as category_name 
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.id = :id AND p.is_active = 1",
            ['id' => $id]
        );
    }
    
    /**
     * Met à jour un produit
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        $allowedFields = ['category_id', 'name', 'description', 'price', 'stock_quantity', 'image_url', 'is_active'];
        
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
     * Supprime un produit
     */
    public function delete($id) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Met à jour le stock
     */
    public function updateStock($id, $quantity) {
        return $this->db->query(
            "UPDATE {$this->table} SET stock_quantity = stock_quantity + :quantity WHERE id = :id",
            ['quantity' => $quantity, 'id' => $id]
        );
    }
    
    /**
     * Récupère les produits populaires
     */
    public function getPopular($limit = 10) {
        return $this->db->fetchAll(
            "SELECT p.*, COUNT(oi.id) as order_count 
             FROM {$this->table} p
             LEFT JOIN order_items oi ON p.id = oi.product_id
             WHERE p.is_active = 1
             GROUP BY p.id
             ORDER BY order_count DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }
    
    /**
     * Récupère les produits en stock bas
     */
    public function getLowStock($threshold = 10) {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} 
             WHERE is_active = 1 AND stock_quantity <= :threshold 
             ORDER BY stock_quantity ASC",
            ['threshold' => $threshold]
        );
    }
    
    /**
     * Compte le nombre total de produits
     */
    public function count($filters = []) {
        $where = [];
        $params = [];
        
        if (!empty($filters['category_id'])) {
            $where[] = "category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(name LIKE :search OR description LIKE :search)";
            $params['search'] = "%{$filters['search']}%";
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as total FROM {$this->table} {$whereClause}",
            $params
        );
        return $result['total'] ?? 0;
    }
}