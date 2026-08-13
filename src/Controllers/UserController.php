<?php
/**
 * Fichier: src/Controllers/UserController.php
 * Contrôleur de gestion des utilisateurs
 */

namespace Senshop\Controllers;

use Senshop\Models\User;
use Senshop\Models\LoyaltyPoint;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class UserController {
    private $userModel;
    private $loyaltyModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->loyaltyModel = new LoyaltyPoint();
    }
    
    /**
     * Liste des utilisateurs (admin)
     */
    public function adminIndex() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        
        $users = $this->userModel->getAll($page, ITEMS_PER_PAGE);
        $total = $this->userModel->count();
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        
        $csrf_token = session_manager()->generateCsrfToken();
        
        ob_start();
        include VIEWS_PATH . '/admin/users.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Profil utilisateur
     */
    public function profile() {
        if (!session_manager()->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        $userId = session_manager()->getUserId();
        $user = $this->userModel->findById($userId);
        $pointsHistory = $this->loyaltyModel->getHistory($userId);
        
        $csrf_token = session_manager()->generateCsrfToken();
        
        ob_start();
        include VIEWS_PATH . '/profile/index.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Met à jour le profil
     */
    public function updateProfile() {
        if (!session_manager()->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/profile');
            exit;
        }
        
        $userId = session_manager()->getUserId();
        
        $validator = new ValidationHelper($_POST);
        $validator->required('full_name')->minLength('full_name', 3);
        $validator->required('email')->email('email');
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/profile');
            exit;
        }
        
        $data = [
            'full_name' => SecurityHelper::sanitizeInput($_POST['full_name']),
            'email' => SecurityHelper::sanitizeInput($_POST['email']),
            'phone' => SecurityHelper::sanitizeInput($_POST['phone'] ?? '')
        ];
        
        // Vérification du mot de passe
        if (!empty($_POST['password'])) {
            $validator->minLength('password', 6);
            $validator->confirm('password', 'password_confirm');
            
            if (!$validator->passes()) {
                $_SESSION['errors'] = $validator->errors();
                header('Location: ' . APP_URL . '/profile');
                exit;
            }
            
            $data['password'] = $_POST['password'];
        }
        
        $this->userModel->update($userId, $data);
        
        // Mise à jour du nom en session
        session_manager()->set('user_name', $data['full_name']);
        
        $this->logAudit('PROFILE_UPDATED', 'USER', $userId);
        
        $_SESSION['success'] = 'Profil mis à jour avec succès !';
        header('Location: ' . APP_URL . '/profile');
        exit;
    }
    
    /**
     * Supprime un utilisateur (admin)
     */
    public function delete($params) {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/users');
            exit;
        }
        
        if ($id == session_manager()->getUserId()) {
            $_SESSION['error'] = 'Vous ne pouvez pas supprimer votre propre compte';
            header('Location: ' . APP_URL . '/admin/users');
            exit;
        }
        
        $this->userModel->delete($id);
        $this->logAudit('USER_DELETED', 'USER', $id);
        
        $_SESSION['success'] = 'Utilisateur supprimé avec succès !';
        header('Location: ' . APP_URL . '/admin/users');
        exit;
    }
    
    /**
     * Change le rôle d'un utilisateur (admin)
     */
    public function changeRole($params) {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/users');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('role')->in('role', ['admin', 'advanced', 'standard']);
        
        if (!$validator->passes()) {
            $_SESSION['error'] = 'Rôle invalide';
            header('Location: ' . APP_URL . '/admin/users');
            exit;
        }
        
        $this->userModel->update($id, ['role' => $_POST['role']]);
        $this->logAudit('USER_ROLE_CHANGED', 'USER', $id, ['new_role' => $_POST['role']]);
        
        $_SESSION['success'] = 'Rôle modifié avec succès !';
        header('Location: ' . APP_URL . '/admin/users');
        exit;
    }
    
    /**
     * Journalisation
     */
    private function logAudit($action, $entityType, $entityId, $details = []) {
        $db = db();
        $userId = session_manager()->getUserId();
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $db->query(
            "INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address, user_agent) 
             VALUES (:user_id, :action, :entity_type, :entity_id, :details, :ip_address, :user_agent)",
            [
                'user_id' => $userId,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'details' => json_encode($details),
                'ip_address' => $ip,
                'user_agent' => $userAgent
            ]
        );
    }
}