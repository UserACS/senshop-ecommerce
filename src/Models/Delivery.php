<?php
/**
 * Fichier: src/Models/Delivery.php
 * Modèle pour la table deliveries
 */

namespace Senshop\Models;

class Delivery {
    private $db;
    private $table = 'deliveries';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Crée une livraison
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (order_id, tracking_number, delivery_person_id, notes) 
                VALUES (:order_id, :tracking_number, :delivery_person_id, :notes)";
        
        return $this->db->query($sql, [
            'order_id' => $data['order_id'],
            'tracking_number' => $data['tracking_number'] ?? $this->generateTrackingNumber(),
            'delivery_person_id' => $data['delivery_person_id'] ?? null,
            'notes' => $data['notes'] ?? null
        ]);
    }
    
    /**
     * Génère un numéro de suivi
     */
    private function generateTrackingNumber() {
        $prefix = 'SEN';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return $prefix . $date . $random;
    }
    
    /**
     * Récupère une livraison par commande
     */
    public function getByOrderId($orderId) {
        return $this->db->fetchOne(
            "SELECT d.*, u.full_name as delivery_person_name 
             FROM {$this->table} d
             LEFT JOIN users u ON d.delivery_person_id = u.id
             WHERE d.order_id = :order_id",
            ['order_id' => $orderId]
        );
    }
    
    /**
     * Récupère les livraisons du jour
     */
    public function getTodayDeliveries() {
        return $this->db->fetchAll(
            "SELECT d.*, o.order_number, u.full_name as client_name, u.phone as client_phone,
                    o.shipping_address
             FROM {$this->table} d
             JOIN orders o ON d.order_id = o.id
             JOIN users u ON o.user_id = u.id
             WHERE DATE(d.created_at) = CURDATE()
             ORDER BY d.created_at ASC"
        );
    }
    
    /**
     * Récupère les livraisons par livreur
     */
    public function getByDeliveryPerson($personId, $date = null) {
        $params = ['person_id' => $personId];
        $dateCondition = '';
        
        if ($date) {
            $dateCondition = 'AND DATE(d.created_at) = :date';
            $params['date'] = $date;
        }
        
        return $this->db->fetchAll(
            "SELECT d.*, o.order_number, u.full_name as client_name, u.phone as client_phone
             FROM {$this->table} d
             JOIN orders o ON d.order_id = o.id
             JOIN users u ON o.user_id = u.id
             WHERE d.delivery_person_id = :person_id
             {$dateCondition}
             ORDER BY d.created_at DESC",
            $params
        );
    }
    
    /**
     * Met à jour le statut de livraison
     */
    public function updateStatus($id, $status, $notes = null) {
        $fields = ['delivery_status = :status'];
        $params = ['status' => $status, 'id' => $id];
        
        switch ($status) {
            case 'assigned':
                $fields[] = 'assigned_at = NOW()';
                break;
            case 'picked_up':
                $fields[] = 'picked_up_at = NOW()';
                break;
            case 'delivered':
                $fields[] = 'delivered_at = NOW()';
                break;
        }
        
        if ($notes) {
            $fields[] = 'notes = :notes';
            $params['notes'] = $notes;
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }
    
    /**
     * Attribue un livreur à une livraison
     */
    public function assignDeliveryPerson($id, $personId) {
        return $this->db->query(
            "UPDATE {$this->table} 
             SET delivery_person_id = :person_id, delivery_status = 'assigned', assigned_at = NOW() 
             WHERE id = :id",
            ['person_id' => $personId, 'id' => $id]
        );
    }
    
    /**
     * Récupère les statistiques de livraison
     */
    public function getStats() {
        return $this->db->fetchOne(
            "SELECT 
                COUNT(*) as total,
                COUNT(CASE WHEN delivery_status = 'delivered' THEN 1 END) as delivered,
                COUNT(CASE WHEN delivery_status = 'in_transit' THEN 1 END) as in_transit,
                COUNT(CASE WHEN delivery_status = 'pending' THEN 1 END) as pending
             FROM {$this->table}"
        );
    }
}