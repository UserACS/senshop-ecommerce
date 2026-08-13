<?php
/**
 * Fichier: src/Controllers/CartController.php
 * Contrôleur de gestion du panier
 */

namespace Senshop\Controllers;

use Senshop\Models\Cart;
use Senshop\Models\Product;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class CartController {
    private $cartModel;
    private $productModel;
    
    public function __construct() {
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }
    
    /**
     * Affiche le panier
     */
    public function index() {
        $userId = session_manager()->getUserId();
        $items = [];
        $total = 0;
        $shippingFee = 0;
        
        if ($userId) {
            $items = $this->cartModel->getByUserId($userId);
            $total = $this->cartModel->getTotal($userId);
        } else {
            // Panier en session pour les invités
            if (isset($_SESSION['guest_cart'])) {
                $items = $this->getGuestCartItems($_SESSION['guest_cart']);
                $total = $this->calculateGuestTotal($items);
            }
        }
        
        // Calcul des frais de livraison
        $shippingFee = $this->calculateShippingFee($total);
        
        ob_start();
        include VIEWS_PATH . '/cart/index.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Ajoute un produit au panier
     */
    public function add() {
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token CSRF invalide']);
            exit;
        }
        
        $productId = (int)$_POST['product_id'];
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        $product = $this->productModel->findById($productId);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
            exit;
        }
        
        if ($product['stock_quantity'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Stock insuffisant']);
            exit;
        }
        
        $userId = session_manager()->getUserId();
        
        if ($userId) {
            // Utilisateur connecté
            $existing = $this->cartModel->findByUserAndProduct($userId, $productId);
            
            if ($existing) {
                $newQuantity = $existing['quantity'] + $quantity;
                $this->cartModel->updateQuantity($existing['id'], $newQuantity);
            } else {
                $this->cartModel->add($userId, $productId, $quantity);
            }
        } else {
            // Panier invité (session)
            if (!isset($_SESSION['guest_cart'])) {
                $_SESSION['guest_cart'] = [];
            }
            
            if (isset($_SESSION['guest_cart'][$productId])) {
                $_SESSION['guest_cart'][$productId] += $quantity;
            } else {
                $_SESSION['guest_cart'][$productId] = $quantity;
            }
        }
        
        echo json_encode(['success' => true, 'message' => 'Produit ajouté au panier']);
        exit;
    }
    
    /**
     * Met à jour la quantité d'un article
     */
    public function update() {
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token CSRF invalide']);
            exit;
        }
        
        $cartId = (int)$_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        $userId = session_manager()->getUserId();
        
        if ($userId) {
            $item = $this->cartModel->findById($cartId);
            if ($item && $item['user_id'] == $userId) {
                $product = $this->productModel->findById($item['product_id']);
                if ($product && $product['stock_quantity'] >= $quantity) {
                    $this->cartModel->updateQuantity($cartId, $quantity);
                    echo json_encode(['success' => true]);
                    exit;
                } else {
                    echo json_encode(['success' => false, 'message' => 'Stock insuffisant']);
                    exit;
                }
            }
        }
        
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
        exit;
    }
    
    /**
     * Supprime un article du panier
     */
    public function remove() {
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token CSRF invalide']);
            exit;
        }
        
        $cartId = (int)$_POST['cart_id'];
        $userId = session_manager()->getUserId();
        
        if ($userId) {
            $item = $this->cartModel->findById($cartId);
            if ($item && $item['user_id'] == $userId) {
                $this->cartModel->remove($cartId);
                echo json_encode(['success' => true]);
                exit;
            }
        }
        
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
        exit;
    }
    
    /**
     * Récupère les articles du panier invité
     */
    private function getGuestCartItems($cart) {
        $items = [];
        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->findById($productId);
            if ($product) {
                $items[] = [
                    'id' => $productId,
                    'product_id' => $productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'image_url' => $product['image_url'],
                    'total' => $product['price'] * $quantity
                ];
            }
        }
        return $items;
    }
    
    /**
     * Calcule le total du panier invité
     */
    private function calculateGuestTotal($items) {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['total'];
        }
        return $total;
    }
    
    /**
     * Calcule les frais de livraison
     */
    private function calculateShippingFee($total) {
        if ($total >= 500000) {
            return 0; // Livraison gratuite
        } elseif ($total >= 200000) {
            return 1500;
        } else {
            return 2000;
        }
    }
}