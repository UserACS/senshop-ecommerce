<?php
/**
 * Fichier: src/Controllers/DashboardController.php
 * Contrôleur du tableau de bord
 */

namespace Senshop\Controllers;

use Senshop\Models\Order;
use Senshop\Models\Product;
use Senshop\Models\User;
use Senshop\Models\AuditLog;

class DashboardController {
    private $orderModel;
    private $productModel;
    private $userModel;
    private $auditModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->productModel = new Product();
        $this->userModel = new User();
        $this->auditModel = new AuditLog();
    }
    
    /**
     * Tableau de bord administrateur
     */
    public function index() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        // Statistiques générales
        $orderStats = $this->orderModel->getStats();
        $totalUsers = $this->userModel->count();
        $totalProducts = $this->productModel->count(['is_active' => 1]);
        $lowStock = $this->productModel->getLowStock(10);
        
        // Ventes mensuelles
        $monthlySales = $this->getMonthlySales();
        
        // Top produits
        $topProducts = $this->getTopProducts();
        
        // Commandes récentes
        $recentOrders = $this->orderModel->getAll(1, 10);
        
        $stats = [
            'total_orders' => $orderStats['total_orders'] ?? 0,
            'total_revenue' => $orderStats['total_revenue'] ?? 0,
            'avg_order_value' => $orderStats['avg_order_value'] ?? 0,
            'pending_orders' => $orderStats['pending_orders'] ?? 0,
            'total_users' => $totalUsers,
            'total_products' => $totalProducts
        ];
        
        $data = [
            'stats' => $stats,
            'monthlySales' => $monthlySales,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'lowStock' => $lowStock,
            'totalPages' => 1
        ];
        
        ob_start();
        include VIEWS_PATH . '/admin/dashboard.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Récupère les ventes mensuelles
     */
    private function getMonthlySales() {
        $db = db();
        $results = $db->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
                    SUM(total_amount) as total 
             FROM orders 
             WHERE payment_status = 'paid' 
             GROUP BY month 
             ORDER BY month DESC 
             LIMIT 12"
        );
        
        $data = [];
        foreach (array_reverse($results) as $row) {
            $data[$row['month']] = (float)$row['total'];
        }
        return $data;
    }
    
    /**
     * Récupère les top produits
     */
    private function getTopProducts($limit = 5) {
        $db = db();
        $results = $db->fetchAll(
            "SELECT p.name, SUM(oi.quantity) as total_sold 
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             GROUP BY oi.product_id
             ORDER BY total_sold DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
        
        $data = [];
        foreach ($results as $row) {
            $data[$row['name']] = (int)$row['total_sold'];
        }
        return $data;
    }
}