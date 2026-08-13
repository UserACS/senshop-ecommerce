<?php
/**
 * Fichier: src/Models/AuditLog.php
 * Modèle pour la table audit_logs
 */

namespace Senshop\Models;

class AuditLog {
    private $db;
    private $table = 'audit_logs';
    
    public function __construct() {
        $this->db = db();
    }
    
    /**
     * Enregistre une action
     */
    public function log($userId, $action, $entityType, $entityId = null, $details = []) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $sql = "INSERT INTO {$this->table} (user_id, action, entity_type, entity_id, details, ip_address, user_agent) 
                VALUES (:user_id, :action, :entity_type, :entity_id, :details, :ip_address, :user_agent)";
        
        return $this->db->query($sql, [
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => json_encode($details),
            'ip_address' => $ip,
            'user_agent' => $userAgent
        ]);
    }
    
    /**
     * Récupère les logs avec filtres
     */
    public function getLogs($page = 1, $limit = ITEMS_PER_PAGE, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (!empty($filters['user_id'])) {
            $where[] = "user_id = :user_id";
            $params['user_id'] = $filters['user_id'];
        }
        
        if (!empty($filters['action'])) {
            $where[] = "action LIKE :action";
            $params['action'] = "%{$filters['action']}%";
        }
        
        if (!empty($filters['date_from'])) {
            $where[] = "created_at >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $where[] = "created_at <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $sql = "SELECT al.*, u.email, u.full_name 
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                {$whereClause}
                ORDER BY al.created_at DESC 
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
     * Compte les logs
     */
    public function count($filters = []) {
        $where = [];
        $params = [];
        
        if (!empty($filters['user_id'])) {
            $where[] = "user_id = :user_id";
            $params['user_id'] = $filters['user_id'];
        }
        
        if (!empty($filters['action'])) {
            $where[] = "action LIKE :action";
            $params['action'] = "%{$filters['action']}%";
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as total FROM {$this->table} {$whereClause}",
            $params
        );
        return $result['total'] ?? 0;
    }
}