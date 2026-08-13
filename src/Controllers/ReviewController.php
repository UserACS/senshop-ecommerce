<?php
/**
 * Fichier: src/Controllers/ReviewController.php
 * Contrôleur de gestion des avis
 */

namespace Senshop\Controllers;

use Senshop\Models\Review;
use Senshop\Models\Product;
use Senshop\Models\LoyaltyPoint;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class ReviewController {
    private $reviewModel;
    private $productModel;
    private $loyaltyModel;
    
    public function __construct() {
        $this->reviewModel = new Review();
        $this->productModel = new Product();
        $this->loyaltyModel = new LoyaltyPoint();
    }
    
    /**
     * Ajoute un avis
     */
    public function store() {
        if (!session_manager()->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter']);
            exit;
        }
        
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'message' => 'Token CSRF invalide']);
            exit;
        }
        
        $validator = new ValidationHelper($_POST);
        $validator->required('product_id')->integer('product_id');
        $validator->required('rating')->integer('rating')->in('rating', [1, 2, 3, 4, 5]);
        $validator->required('comment')->minLength('comment', 10);
        
        if (!$validator->passes()) {
            echo json_encode(['success' => false, 'errors' => $validator->errors()]);
            exit;
        }
        
        $userId = session_manager()->getUserId();
        $productId = (int)$_POST['product_id'];
        
        // Vérifier si l'utilisateur a déjà noté ce produit
        if ($this->reviewModel->hasUserReviewed($userId, $productId)) {
            echo json_encode(['success' => false, 'message' => 'Vous avez déjà noté ce produit']);
            exit;
        }
        
        // Création de l'avis
        $data = [
            'user_id' => $userId,
            'product_id' => $productId,
            'rating' => (int)$_POST['rating'],
            'comment' => SecurityHelper::sanitizeInput($_POST['comment'])
        ];
        
        $this->reviewModel->create($data);
        
        // Points de fidélité
        $this->loyaltyModel->addPoints($userId, 10, 'review', $productId);
        
        $this->logAudit('REVIEW_CREATED', 'REVIEW', null, ['product_id' => $productId]);
        
        echo json_encode(['success' => true, 'message' => 'Avis ajouté avec succès ! +10 points']);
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