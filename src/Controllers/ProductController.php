<?php
/**
 * Fichier: src/Controllers/ProductController.php
 * Contrôleur de gestion des produits
 */

namespace Senshop\Controllers;

use Senshop\Models\Product;
use Senshop\Models\Category;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class ProductController {
    private $productModel;
    private $categoryModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }
    
    /**
     * Liste des produits (admin)
     */
    public function index() {
        // Vérification des droits
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            echo "Accès refusé";
            exit;
        }
        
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
        $categories = $this->categoryModel->getAll();
        
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        
        ob_start();
        include VIEWS_PATH . '/admin/products.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Formulaire de création de produit
     */
    public function create() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $csrf_token = session_manager()->generateCsrfToken();
        $categories = $this->categoryModel->getAll();
        
        ob_start();
        include VIEWS_PATH . '/admin/product_form.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Enregistre un nouveau produit
     */
    public function store() {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        // Vérification CSRF
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/products/create');
            exit;
        }
        
        // Validation
        $validator = new ValidationHelper($_POST);
        $validator->required('name')->minLength('name', 3);
        $validator->required('category_id')->integer('category_id');
        $validator->required('price')->numeric('price');
        $validator->required('stock_quantity')->integer('stock_quantity');
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/admin/products/create');
            exit;
        }
        
        // Traitement de l'image
        $imageUrl = $this->handleImageUpload($_FILES['image'] ?? null);
        
        // Création du produit
        $data = [
            'category_id' => $_POST['category_id'],
            'name' => SecurityHelper::sanitizeInput($_POST['name']),
            'description' => SecurityHelper::sanitizeInput($_POST['description'] ?? ''),
            'price' => $_POST['price'],
            'stock_quantity' => $_POST['stock_quantity'],
            'image_url' => $imageUrl,
            'is_active' => $_POST['is_active'] ?? 1
        ];
        
        $this->productModel->create($data);
        
        // Journalisation
        $this->logAudit('PRODUCT_CREATED', 'PRODUCT', null, ['name' => $data['name']]);
        
        $_SESSION['success'] = 'Produit créé avec succès !';
        header('Location: ' . APP_URL . '/admin/products');
        exit;
    }
    
    /**
     * Formulaire d'édition de produit
     */
    public function edit($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Produit non trouvé';
            header('Location: ' . APP_URL . '/admin/products');
            exit;
        }
        
        $csrf_token = session_manager()->generateCsrfToken();
        $categories = $this->categoryModel->getAll();
        
        ob_start();
        include VIEWS_PATH . '/admin/product_form.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
    
    /**
     * Met à jour un produit
     */
    public function update($params) {
        if (!in_array(session_manager()->getUserRole(), ['admin', 'advanced'])) {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header("Location: " . APP_URL . "/admin/products/{$id}/edit");
            exit;
        }
        
        // Validation
        $validator = new ValidationHelper($_POST);
        $validator->required('name')->minLength('name', 3);
        $validator->required('category_id')->integer('category_id');
        $validator->required('price')->numeric('price');
        $validator->required('stock_quantity')->integer('stock_quantity');
        
        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header("Location: " . APP_URL . "/admin/products/{$id}/edit");
            exit;
        }
        
        // Traitement de la nouvelle image
        $imageUrl = null;
        if (!empty($_FILES['image']['name'])) {
            $imageUrl = $this->handleImageUpload($_FILES['image']);
        }
        
        $data = [
            'category_id' => $_POST['category_id'],
            'name' => SecurityHelper::sanitizeInput($_POST['name']),
            'description' => SecurityHelper::sanitizeInput($_POST['description'] ?? ''),
            'price' => $_POST['price'],
            'stock_quantity' => $_POST['stock_quantity'],
            'is_active' => $_POST['is_active'] ?? 1
        ];
        
        if ($imageUrl) {
            $data['image_url'] = $imageUrl;
        }
        
        $this->productModel->update($id, $data);
        
        $this->logAudit('PRODUCT_UPDATED', 'PRODUCT', $id, ['name' => $data['name']]);
        
        $_SESSION['success'] = 'Produit mis à jour avec succès !';
        header('Location: ' . APP_URL . '/admin/products');
        exit;
    }
    
    /**
     * Supprime un produit
     */
    public function delete($params) {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $id = $params['id'] ?? 0;
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token CSRF invalide';
            header('Location: ' . APP_URL . '/admin/products');
            exit;
        }
        
        $product = $this->productModel->findById($id);
        if ($product) {
            $this->productModel->delete($id);
            $this->logAudit('PRODUCT_DELETED', 'PRODUCT', $id, ['name' => $product['name']]);
            $_SESSION['success'] = 'Produit supprimé avec succès !';
        }
        
        header('Location: ' . APP_URL . '/admin/products');
        exit;
    }
    
    /**
     * Gestion de l'upload d'image
     */
    private function handleImageUpload($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['error'] = 'Type de fichier non autorisé';
            return null;
        }
        
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = 'Fichier trop volumineux (max 2MB)';
            return null;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $uploadPath = UPLOADS_PATH . '/products/' . $filename;
        
        if (!is_dir(UPLOADS_PATH . '/products/')) {
            mkdir(UPLOADS_PATH . '/products/', 0777, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return '/uploads/products/' . $filename;
        }
        
        return null;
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