<?php
/**
 * Fichier: src/Models/Category.php
 * Modèle pour la table categories
 */

namespace Senshop\Models;

class Category {
    private $db;
    private $table = 'categories';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Crée une catégorie
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (name, description, parent_id) 
                VALUES (:name, :description, :parent_id)";
        
        return $this->db->query($sql, [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? null
        ]);
    }
    
    /**
     * Récupère toutes les catégories
     */
    public function getAll() {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY name ASC"
        );
    }
    
    /**
     * Récupère les catégories avec leur nombre de produits
     */
    public function getAllWithCount() {
        return $this->db->fetchAll(
            "SELECT c.*, COUNT(p.id) as product_count 
             FROM {$this->table} c
             LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
             GROUP BY c.id
             ORDER BY c.name ASC"
        );
    }
    
    /**
     * Récupère les catégories principales (sans parent)
     */
    public function getMainCategories() {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE parent_id IS NULL ORDER BY name ASC"
        );
    }
    
    /**
     * Récupère les sous-catégories d'une catégorie
     */
    public function getSubCategories($parentId) {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE parent_id = :parent_id ORDER BY name ASC",
            ['parent_id' => $parentId]
        );
    }
    
    /**
     * Récupère une catégorie par son ID
     */
    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
    
    /**
     * Met à jour une catégorie
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        $allowedFields = ['name', 'description', 'parent_id'];
        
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
     * Supprime une catégorie
     */
    public function delete($id) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = :id",
            ['id' => $id]
        );
    }
}