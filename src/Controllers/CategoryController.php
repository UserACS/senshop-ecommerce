<?php
/**
 * Fichier: src/Controllers/CategoryController.php
 * Contrôleur de gestion des catégories
 */

namespace Senshop\Controllers;

use Senshop\Models\Category;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class CategoryController {
    private $categoryModel;
    
    public function __construct() {
        $this->categoryModel = new Category();
    }
    
    /**
     * Liste des catégories
     */
    public function index() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $categories = $this->categoryModel->getAllWithCount();
        $csrf_token = session_manager()->generateCsrfToken();
        
        ob_start();
        include VIEWS_PATH . '/admin/categories.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Crée une catégorie
     */
    public function store() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('name')->minLength('name', 2);
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        $data = [
            'name' => SecurityHelper::sanitizeInput($_POST['name']),
            'description' => SecurityHelper::sanitizeInput($_POST['description'] ?? ''),
            'parent_id' => !empty($_POST['parent_id']) ? $_POST['parent_id'] : null
        ];
        
        $this->categoryModel->create($data);
        
        $this->logAudit('CATEGORY_CREATED', 'CATEGORY', null, ['name' => $data['name']]);
        
        $_SESSION['success'] = 'Catégorie créée avec succès !';
        header('Location: ' . APP_URL . '/admin/categories');
        exit;
    }
    
    /**
     * Met à jour une catégorie
     */
    public function update($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('name')->minLength('name', 2);
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        $data = [
            'name' => SecurityHelper::sanitizeInput($_POST['name']),
            'description' => SecurityHelper::sanitizeInput($_POST['description'] ?? ''),
            'parent_id' => !empty($_POST['parent_id']) ? $_POST['parent_id'] : null
        ];
        
        $this->categoryModel->update($id, $data);
        
        $this->logAudit('CATEGORY_UPDATED', 'CATEGORY', $id, ['name' => $data['name']]);
        
        $_SESSION['success'] = 'Catégorie mise à jour avec succès !';
        header('Location: ' . APP_URL . '/admin/categories');
        exit;
    }
    
    /**
     * Supprime une catégorie
     */
    public function delete($params) {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        $category = $this->categoryModel->findById($id);
        if ($category) {
            $this->categoryModel->delete($id);
            $this->logAudit('CATEGORY_DELETED', 'CATEGORY', $id, ['name' => $category['name']]);
            $_SESSION['success'] = 'Catégorie supprimée avec succès !';
        }
        
        header('Location: ' . APP_URL . '/admin/categories');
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