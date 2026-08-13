<?php
/**
 * Fichier: src/Controllers/ExportController.php
 * Contrôleur d'export PDF et Excel
 */

namespace Senshop\Controllers;

use Senshop\Models\Order;
use Senshop\Models\OrderItem;
use Senshop\Models\Product;
use Senshop\Models\User;
use Senshop\Helpers\ExportHelper;

class ExportController {
    private $orderModel;
    private $orderItemModel;
    private $productModel;
    private $userModel;
    private $exportHelper;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->productModel = new Product();
        $this->userModel = new User();
        $this->exportHelper = new ExportHelper();
    }
    
    /**
     * Export des commandes
     */
    public function orders() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $format = $_GET['format'] ?? 'csv';
        $orderId = $_GET['id'] ?? null;
        $type = $_GET['type'] ?? 'invoice';
        
        if ($orderId) {
            // Export d'une commande spécifique
            $order = $this->orderModel->findById($orderId);
            $items = $this->orderItemModel->getByOrderId($orderId);
            
            if (!$order) {
                $_SESSION['error'] = 'Commande non trouvée';
                header('Location: ' . APP_URL . '/admin/orders');
                exit;
            }
            
            if ($format === 'pdf') {
                if ($type === 'delivery') {
                    $this->exportHelper->exportDeliveryNote($order, $items);
                } else {
                    $this->exportHelper->exportInvoice($order, $items);
                }
            }
        } else {
            // Export de toutes les commandes (CSV)
            if ($format === 'csv') {
                $filters = [
                    'status' => $_GET['status'] ?? '',
                    'date_from' => $_GET['date_from'] ?? '',
                    'date_to' => $_GET['date_to'] ?? ''
                ];
                $orders = $this->orderModel->getAll(1, 1000, $filters);
                $this->exportHelper->exportOrdersCSV($orders);
            }
        }
        
        exit;
    }
    
    /**
     * Export des produits
     */
    public function products() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $format = $_GET['format'] ?? 'csv';
        
        if ($format === 'csv') {
            $products = $this->productModel->getAll(1, 1000);
            $this->exportHelper->exportProductsCSV($products);
        }
        
        exit;
    }
    
    /**
     * Export des utilisateurs
     */
    public function users() {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $format = $_GET['format'] ?? 'csv';
        
        if ($format === 'csv') {
            $users = $this->userModel->getAll(1, 1000);
            $this->exportHelper->exportUsersCSV($users);
        }
        
        exit;
    }
}