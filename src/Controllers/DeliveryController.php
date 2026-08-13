<?php
/**
 * Fichier: src/Controllers/DeliveryController.php
 * Contrôleur de gestion des livraisons
 */

namespace Senshop\Controllers;

use Senshop\Models\Delivery;
use Senshop\Models\Order;
use Senshop\Models\User;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;
use Senshop\Helpers\EmailHelper;

class DeliveryController {
    private $deliveryModel;
    private $orderModel;
    private $userModel;
    private $emailHelper;
    
    public function __construct() {
        $this->deliveryModel = new Delivery();
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->emailHelper = new EmailHelper();
    }
    
    /**
     * Dashboard livreur
     */
    /**
     * Livraisons du jour (alias de index pour les livreurs)
     */
    public function today($params = []) {
        return $this->index($params);
    }

    public function index() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced', 'standard'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $userId = session_manager()->getUserId();
        $user = $this->userModel->findById($userId);
        
        // Si c'est un livreur (role standard), on affiche ses livraisons
        if ($user['role'] === 'standard') {
            $deliveries = $this->deliveryModel->getByDeliveryPerson($userId);
            $stats = $this->deliveryModel->getStats();
        } else {
            // Admin/Advanced voit toutes les livraisons
            $deliveries = $this->deliveryModel->getTodayDeliveries();
            $stats = $this->deliveryModel->getStats();
            $deliveryPersons = $this->userModel->getAll(1, 100);
        }
        
        $csrf_token = session_manager()->generateCsrfToken();
        
        ob_start();
        include VIEWS_PATH . '/delivery/dashboard.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Assigner un livreur à une livraison (admin)
     */
    public function assign($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/delivery');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('delivery_person_id')->integer('delivery_person_id');
        
        if (!$validator->passes()) {
            $_SESSION['error'] = 'Livreur invalide';
            header('Location: ' . APP_URL . '/delivery');
            exit;
        }
        
        $this->deliveryModel->assignDeliveryPerson($id, $_POST['delivery_person_id']);
        
        // Récupérer la commande pour envoyer une notification
        $delivery = $this->deliveryModel->getByOrderId($id);
        $order = $this->orderModel->findById($delivery['order_id']);
        
        if ($order) {
            $this->emailHelper->sendDeliveryNotification($order, $delivery);
        }
        
        $this->logAudit('DELIVERY_ASSIGNED', 'DELIVERY', $id, ['delivery_person_id' => $_POST['delivery_person_id']]);
        
        $_SESSION['success'] = 'Livreur assigné avec succès !';
        header('Location: ' . APP_URL . '/delivery');
        exit;
    }
    
    /**
     * Met à jour le statut d'une livraison
     */
    public function updateStatus($params) {
        if (!session_manager()->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/delivery');
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('status')->in('status', ['pending', 'assigned', 'picked_up', 'in_transit', 'delivered', 'failed']);
        
        if (!$validator->passes()) {
            $_SESSION['error'] = 'Statut invalide';
            header('Location: ' . APP_URL . '/delivery');
            exit;
        }
        
        $delivery = $this->deliveryModel->getByOrderId($id);
        
        // Vérifier que l'utilisateur est autorisé
        $userId = session_manager()->getUserId();
        $userRole = session_manager()->getUserRole();
        
        if ($userRole === 'standard') {
            // Un livreur ne peut mettre à jour que ses propres livraisons
            if ($delivery['delivery_person_id'] != $userId) {
                $_SESSION['error'] = 'Vous n\'êtes pas autorisé';
                header('Location: ' . APP_URL . '/delivery');
                exit;
            }
        }
        
        $this->deliveryModel->updateStatus($id, $_POST['status'], $_POST['notes'] ?? null);
        
        // Si livré, mettre à jour la commande
        if ($_POST['status'] === 'delivered') {
            $delivery = $this->deliveryModel->getByOrderId($id);
            if ($delivery) {
                $this->orderModel->update($delivery['order_id'], ['status' => 'delivered']);
            }
        }
        
        $this->logAudit('DELIVERY_STATUS_UPDATED', 'DELIVERY', $id, ['status' => $_POST['status']]);
        
        $_SESSION['success'] = 'Statut de livraison mis à jour !';
        header('Location: ' . APP_URL . '/delivery');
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