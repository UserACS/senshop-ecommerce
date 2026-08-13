<?php
/**
 * Fichier: src/Controllers/PaymentController.php
 * Contrôleur de gestion des paiements
 */

namespace Senshop\Controllers;

use Senshop\Models\Order;
use Senshop\Models\OrderItem;
use Senshop\Models\Cart;
use Senshop\Models\Product;
use Senshop\Models\Coupon;
use Senshop\Models\LoyaltyPoint;
use Senshop\Models\Delivery;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;
use Senshop\Helpers\EmailHelper;

class PaymentController {
    private $orderModel;
    private $orderItemModel;
    private $cartModel;
    private $productModel;
    private $couponModel;
    private $loyaltyModel;
    private $deliveryModel;
    private $emailHelper;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->cartModel = new Cart();
        $this->productModel = new Product();
        $this->couponModel = new Coupon();
        $this->loyaltyModel = new LoyaltyPoint();
        $this->deliveryModel = new Delivery();
        $this->emailHelper = new EmailHelper();
    }
    
    /**
     * Affiche la page de paiement
     */
    public function checkout() {
        if (!session_manager()->isLoggedIn()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        
        $userId = session_manager()->getUserId();
        $cartItems = $this->cartModel->getByUserId($userId);
        
        if (empty($cartItems)) {
            $_SESSION['error'] = 'Votre panier est vide';
            header('Location: ' . APP_URL . '/cart');
            exit;
        }
        
        $total = $this->cartModel->getTotal($userId);
        $shippingFee = $this->calculateShippingFee($total);
        $grandTotal = $total + $shippingFee;
        
        $csrf_token = session_manager()->generateCsrfToken();
        
        ob_start();
        include VIEWS_PATH . '/payment/checkout.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Traite le paiement
     */
    public function process() {
        if (!session_manager()->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter']);
            exit;
        }
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token CSRF invalide']);
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('payment_method')->in('payment_method', ['wave', 'orange_money', 'free_money']);
        $validator->required('shipping_address')->minLength('shipping_address', 10);
        $validator->required('phone');
        
        if (!$validator->passes()) {
            echo json_encode(['success' => false, 'errors' => $validator->errors()]);
            exit;
        }
        
        $userId = session_manager()->getUserId();
        $cartItems = $this->cartModel->getByUserId($userId);
        
        if (empty($cartItems)) {
            echo json_encode(['success' => false, 'message' => 'Panier vide']);
            exit;
        }
        
        // Vérifier les stocks
        foreach ($cartItems as $item) {
            if ($item['stock_quantity'] < $item['quantity']) {
                echo json_encode(['success' => false, 'message' => "Stock insuffisant pour {$item['name']}"]);
                exit;
            }
        }
        
        $total = $this->cartModel->getTotal($userId);
        $shippingFee = $this->calculateShippingFee($total);
        
        // Appliquer le coupon si présent
        $discount = 0;
        $couponCode = null;
        
        if (!empty($_POST['coupon_code'])) {
            $coupon = $this->couponModel->validate($_POST['coupon_code'], $total);
            if ($coupon) {
                $discount = $this->couponModel->calculateDiscount($coupon, $total);
                $couponCode = $coupon['code'];
                // Incrémenter l'utilisation
                $this->couponModel->incrementUsage($coupon['id']);
            }
        }
        
        // Création de la commande
        $grandTotal = $total + $shippingFee - $discount;
        
        $orderData = [
            'user_id' => $userId,
            'total_amount' => $grandTotal,
            'shipping_fee' => $shippingFee,
            'discount_amount' => $discount,
            'coupon_code' => $couponCode,
            'payment_method' => $_POST['payment_method'],
            'shipping_address' => SecurityHelper::sanitizeInput($_POST['shipping_address']),
            'delivery_notes' => SecurityHelper::sanitizeInput($_POST['delivery_notes'] ?? '')
        ];
        
        $orderId = $this->orderModel->create($orderData);
        
        if (!$orderId) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la création de la commande']);
            exit;
        }
        
        // Ajout des articles
        foreach ($cartItems as $item) {
            $this->orderItemModel->create([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'total_price' => $item['price'] * $item['quantity']
            ]);
            
            // Mise à jour du stock
            $this->productModel->updateStock($item['product_id'], -$item['quantity']);
        }
        
        // Points de fidélité
        $points = $this->loyaltyModel->calculatePointsForPurchase($grandTotal);
        if ($points > 0) {
            $this->loyaltyModel->addPoints($userId, $points, 'purchase', $orderId);
        }
        
        // Création de la livraison
        $this->deliveryModel->create([
            'order_id' => $orderId
        ]);
        
        // Vider le panier
        $this->cartModel->clear($userId);
        
        // Journalisation
        $this->logAudit('ORDER_CREATED', 'ORDER', $orderId, ['total' => $grandTotal]);
        
        // Envoi de l'email de confirmation
        $order = $this->orderModel->findById($orderId);
        $items = $this->orderItemModel->getByOrderId($orderId);
        $this->emailHelper->sendOrderConfirmation($order, $items);
        
        echo json_encode([
            'success' => true,
            'message' => 'Commande confirmée !',
            'order_id' => $orderId,
            'order_number' => $order['order_number']
        ]);
        exit;
    }
    
    /**
     * Gère le callback de paiement mobile money
     */
    public function callback() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Ici, vérification du paiement avec Wave/Orange Money/Free Money
        // Selon le provider, adapter la logique
        
        if (isset($data['order_id']) && isset($data['status'])) {
            $orderId = $data['order_id'];
            $status = $data['status'];
            
            if ($status === 'success') {
                $this->orderModel->updatePaymentStatus($orderId, 'paid');
                $this->orderModel->update($orderId, ['status' => 'processing']);
                
                $this->logAudit('PAYMENT_CONFIRMED', 'ORDER', $orderId, ['status' => 'paid']);
            }
        }
        
        header('HTTP/1.1 200 OK');
        echo json_encode(['status' => 'ok']);
        exit;
    }
    
    /**
     * Calcule les frais de livraison
     */
    private function calculateShippingFee($total) {
        if ($total >= 500000) {
            return 0;
        } elseif ($total >= 200000) {
            return 1500;
        } else {
            return 2000;
        }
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