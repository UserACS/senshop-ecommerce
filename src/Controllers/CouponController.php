<?php
/**
 * Fichier: src/Controllers/CouponController.php
 * Contrôleur de gestion des coupons
 */

namespace Senshop\Controllers;

use Senshop\Models\Coupon;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class CouponController {
    private $couponModel;
    
    public function __construct() {
        $this->couponModel = new Coupon();
    }
    
    /**
     * Liste des coupons (admin)
     */
    public function index() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $page = $_GET['page'] ?? 1;
        $coupons = $this->couponModel->getAll($page, ITEMS_PER_PAGE);
        $total = $this->couponModel->count();
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        
        $csrf_token = session_manager()->generateCsrfToken();
        
        ob_start();
        include VIEWS_PATH . '/admin/coupons.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Crée un coupon
     */
    public function store() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/coupons');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('code')->minLength('code', 3);
        $validator->required('discount_type')->in('discount_type', ['percentage', 'fixed']);
        $validator->required('discount_value')->numeric('discount_value');
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/admin/coupons');
            exit;
        }
        
        // Vérifier si le code existe déjà
        $existing = $this->couponModel->findByCode($_POST['code']);
        if ($existing) {
            $_SESSION['error'] = 'Ce code existe déjà';
            header('Location: ' . APP_URL . '/admin/coupons');
            exit;
        }
        
        $data = [
            'code' => strtoupper(trim($_POST['code'])),
            'discount_type' => $_POST['discount_type'],
            'discount_value' => $_POST['discount_value'],
            'min_order_amount' => $_POST['min_order_amount'] ?? 0,
            'max_discount' => $_POST['max_discount'] ?? null,
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => $_POST['end_date'] ?? null,
            'usage_limit' => $_POST['usage_limit'] ?? null,
            'is_active' => $_POST['is_active'] ?? 1
        ];
        
        $this->couponModel->create($data);
        $this->logAudit('COUPON_CREATED', 'COUPON', null, ['code' => $data['code']]);
        
        $_SESSION['success'] = 'Coupon créé avec succès !';
        header('Location: ' . APP_URL . '/admin/coupons');
        exit;
    }
    
    /**
     * Met à jour un coupon
     */
    public function update($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/coupons');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('code')->minLength('code', 3);
        $validator->required('discount_type')->in('discount_type', ['percentage', 'fixed']);
        $validator->required('discount_value')->numeric('discount_value');
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/admin/coupons');
            exit;
        }
        
        $data = [
            'code' => strtoupper(trim($_POST['code'])),
            'discount_type' => $_POST['discount_type'],
            'discount_value' => $_POST['discount_value'],
            'min_order_amount' => $_POST['min_order_amount'] ?? 0,
            'max_discount' => $_POST['max_discount'] ?? null,
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => $_POST['end_date'] ?? null,
            'usage_limit' => $_POST['usage_limit'] ?? null,
            'is_active' => $_POST['is_active'] ?? 1
        ];
        
        $this->couponModel->update($id, $data);
        $this->logAudit('COUPON_UPDATED', 'COUPON', $id, ['code' => $data['code']]);
        
        $_SESSION['success'] = 'Coupon mis à jour avec succès !';
        header('Location: ' . APP_URL . '/admin/coupons');
        exit;
    }
    
    /**
     * Supprime un coupon
     */
    public function delete($params) {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/coupons');
            exit;
        }
        
        $coupon = $this->couponModel->findById($id);
        if ($coupon) {
            $this->couponModel->delete($id);
            $this->logAudit('COUPON_DELETED', 'COUPON', $id, ['code' => $coupon['code']]);
            $_SESSION['success'] = 'Coupon supprimé avec succès !';
        }
        
        header('Location: ' . APP_URL . '/admin/coupons');
        exit;
    }
    
    /**
     * Valide un coupon (AJAX)
     */
    public function validate() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['code'])) {
            echo json_encode(['success' => false, 'message' => 'Code requis']);
            exit;
        }
        
        $coupon = $this->couponModel->validate($data['code']);
        
        if ($coupon) {
            echo json_encode([
                'success' => true,
                'message' => 'Code promo valide !',
                'coupon' => $coupon
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Code promo invalide ou expiré'
            ]);
        }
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