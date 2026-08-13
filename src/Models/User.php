<?php
/**
 * Fichier: src/Models/User.php
 * Modèle pour la table users
 * CORRIGÉ: ajout de findByEmailRaw() pour la connexion (sans filtre is_active)
 */

namespace Senshop\Models;

use Senshop\Helpers\SecurityHelper;

class User {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = db();
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function create($data) {
        $data['password_hash'] = SecurityHelper::hashPassword($data['password']);

        $sql = "INSERT INTO {$this->table} (email, password_hash, full_name, phone, role)
                VALUES (:email, :password_hash, :full_name, :phone, :role)";

        return $this->db->query($sql, [
            'email'         => $data['email'],
            'password_hash' => $data['password_hash'],
            'full_name'     => $data['full_name'],
            'phone'         => $data['phone'] ?? null,
            'role'          => $data['role'] ?? 'standard'
        ]);
    }

    /**
     * Trouve un utilisateur par son email (tous comptes, pour l'authentification)
     * NOUVEAU: retourne aussi les comptes inactifs pour un meilleur message d'erreur
     */
    public function findByEmailRaw($email) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE email = :email",
            ['email' => $email]
        );
    }

    /**
     * Trouve un utilisateur actif par son email
     */
    public function findByEmail($email) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE email = :email AND is_active = 1",
            ['email' => $email]
        );
    }

    /**
     * Trouve un utilisateur par son ID
     */
    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = :id AND is_active = 1",
            ['id' => $id]
        );
    }

    /**
     * Récupère tous les utilisateurs avec pagination
     */
    public function getAll($page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;

        $sql  = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Compte le nombre total d'utilisateurs actifs
     */
    public function count() {
        $result = $this->db->fetchOne("SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1");
        return $result['total'] ?? 0;
    }

    /**
     * Met à jour un utilisateur
     */
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['full_name', 'phone', 'email', 'role', 'is_active'];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[]      = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }

        if (isset($data['password']) && !empty($data['password'])) {
            $fields[]               = "password_hash = :password_hash";
            $params['password_hash'] = SecurityHelper::hashPassword($data['password']);
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Supprime un utilisateur (soft delete)
     */
    public function delete($id) {
        return $this->db->query(
            "UPDATE {$this->table} SET is_active = 0 WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Ajoute des points de fidélité
     */
    public function addPoints($userId, $points) {
        return $this->db->query(
            "UPDATE {$this->table} SET points = points + :points WHERE id = :id",
            ['points' => $points, 'id' => $userId]
        );
    }

    /**
     * Met à jour la dernière connexion
     */
    public function updateLastLogin($userId) {
        return $this->db->query(
            "UPDATE {$this->table} SET last_login = NOW() WHERE id = :id",
            ['id' => $userId]
        );
    }

    /**
     * Recherche d'utilisateurs
     */
    public function search($query, $page = 1, $limit = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $limit;

        $sql  = "SELECT * FROM {$this->table}
                WHERE is_active = 1
                AND (email LIKE :query OR full_name LIKE :query OR phone LIKE :query)
                ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':query',  "%$query%");
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
