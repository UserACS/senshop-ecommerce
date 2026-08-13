<?php
/**
 * Fichier: src/Controllers/OrderController.php
 * Contrôleur de gestion des commandes
 */

namespace Senshop\Controllers;

use Senshop\Models\Order;
use Senshop\Models\OrderItem;
use Senshop\Models\Product;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class OrderController {
    private $orderModel;
    private $orderItemModel;
    private $productModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->productModel = new Product();
    }
    
    /**
     * Liste des commandes (admin)
     */
    public function adminIndex() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $page = $_GET['page'] ?? 1;
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';
        
        $filters = [
            'status' => $status,
            'search' => $search
        ];
        
        $orders = $this->orderModel->getAll($page, ITEMS_PER_PAGE, $filters);
        $total = $this->orderModel->count($filters);
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        $stats = $this->orderModel->getStats();
        
        ob_start();
        include VIEWS_PATH . '/admin/orders.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Détails d'une commande (admin)
     */
    public function show($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        $order = $this->orderModel->findById($id);
        
        if (!$order) {
            $_SESSION['error'] = 'Commande non trouvée';
            header('Location: ' . APP_URL . '/admin/orders');
            exit;
        }
        
        $items = $this->orderItemModel->getByOrderId($id);
        
        ob_start();
        include VIEWS_PATH . '/admin/order_detail.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Met à jour le statut d'une commande
     */
    public function updateStatus($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/orders');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('status')->in('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'returned']);
        
        if (!$validator->passes()) {
            $_SESSION['error'] = 'Statut invalide';
            header('Location: ' . APP_URL . '/admin/orders');
            exit;
        }
        
        $oldStatus = $this->orderModel->findById($id);
        $this->orderModel->update($id, ['status' => $_POST['status']]);
        
        $this->logAudit('ORDER_STATUS_UPDATED', 'ORDER', $id, [
            'old_status' => $oldStatus['status'] ?? null,
            'new_status' => $_POST['status']
        ]);
        
        $_SESSION['success'] = 'Statut de la commande mis à jour avec succès !';
        header("Location: " . APP_URL . "/admin/orders/{$id}");
        exit;
    }
    
    /**
     * Historique des commandes client
     */
    public function index() {
        if (!session_manager()->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        $userId = session_manager()->getUserId();
        $page = $_GET['page'] ?? 1;
        $orders = $this->orderModel->getByUserId($userId, $page, ITEMS_PER_PAGE);
        $total = $this->orderModel->count(['user_id' => $userId]);
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        
        ob_start();
        include VIEWS_PATH . '/orders/history.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Détails commande client
     */
    public function clientShow($params) {
        if (!session_manager()->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        $order = $this->orderModel->findById($id);
        
        if (!$order || $order['user_id'] != session_manager()->getUserId()) {
            $_SESSION['error'] = 'Commande non trouvée';
            header('Location: ' . APP_URL . '/orders');
            exit;
        }
        
        $items = $this->orderItemModel->getByOrderId($id);
        
        ob_start();
        include VIEWS_PATH . '/orders/detail.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/client.php';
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