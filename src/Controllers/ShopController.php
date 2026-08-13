<?php
/**
 * Fichier: src/Controllers/ShopController.php
 * Contrôleur de la boutique publique
 */

namespace Senshop\Controllers;

use Senshop\Models\Product;
use Senshop\Models\Category;
use Senshop\Models\Review;
use Senshop\Helpers\SecurityHelper;

class ShopController {
    private $productModel;
    private $categoryModel;
    private $reviewModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->reviewModel = new Review();
    }
    
    /**
     * Page d'accueil de la boutique
     */
    public function index() {
        $page = $_GET['page'] ?? 1;
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $minPrice = $_GET['min_price'] ?? '';
        $maxPrice = $_GET['max_price'] ?? '';
        
        $filters = [
            'search' => $search,
            'category_id' => $category,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'is_active' => 1
        ];
        
        $products = $this->productModel->getAll($page, ITEMS_PER_PAGE, $filters);
        $total = $this->productModel->count($filters);
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        $categories = $this->categoryModel->getAllWithCount();
        $popularProducts = $this->productModel->getPopular(4);
        
        ob_start();
        include VIEWS_PATH . '/shop/index.php';
        $content = ob_get_clean();
        
        $page_title = 'Boutique';
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Fiche produit
     */
    public function show($params) {
        $id = $params['id'] ?? 0;
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Produit non trouvé';
            header('Location: ' . APP_URL . '/shop');
            exit;
        }
        
        $reviews = $this->reviewModel->getByProductId($id);
        $averageRating = $this->reviewModel->getAverageRating($id);
        $relatedProducts = $this->productModel->getAll(1, 4, [
            'category_id' => $product['category_id'],
            'is_active' => 1
        ]);
        
        $csrf_token = session_manager()->generateCsrfToken();
        $hasReviewed = false;
        
        if (session_manager()->isLoggedIn()) {
            $hasReviewed = $this->reviewModel->hasUserReviewed(session_manager()->getUserId(), $id);
        }
        
        ob_start();
        include VIEWS_PATH . '/shop/product.php';
        $content = ob_get_clean();
        
        $page_title = $product['name'];
        include VIEWS_PATH . '/layouts/client.php';
    }
    
    /**
     * Catégorie de produits
     */
    public function category($params) {
        $id = $params['id'] ?? 0;
        $category = $this->categoryModel->findById($id);
        
        if (!$category) {
            $_SESSION['error'] = 'Catégorie non trouvée';
            header('Location: ' . APP_URL . '/shop');
            exit;
        }
        
        $page = $_GET['page'] ?? 1;
        $products = $this->productModel->getAll($page, ITEMS_PER_PAGE, [
            'category_id' => $id,
            'is_active' => 1
        ]);
        $total = $this->productModel->count(['category_id' => $id, 'is_active' => 1]);
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        
        ob_start();
        include VIEWS_PATH . '/shop/category.php';
        $content = ob_get_clean();
        
        $page_title = $category['name'];
        include VIEWS_PATH . '/layouts/client.php';
    }
}