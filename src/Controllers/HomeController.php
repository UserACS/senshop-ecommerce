<?php
/**
 * Fichier: src/Controllers/HomeController.php
 * Contrôleur de la page d'accueil
 * CORRIGÉ: gestion des erreurs si les modèles échouent
 */

namespace Senshop\Controllers;

use Senshop\Models\Product;
use Senshop\Models\Category;

class HomeController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel  = new Product();
        $this->categoryModel = new Category();
    }

    /**
     * Page d'accueil
     */
    public function index($params = []) {
        try {
            $popularProducts = $this->productModel->getPopular(8);
            $newProducts     = $this->productModel->getAll(1, 4, ['is_active' => 1]);
            $categories      = $this->categoryModel->getAllWithCount();
        } catch (\Exception $e) {
            error_log("HomeController::index erreur: " . $e->getMessage());
            $popularProducts = [];
            $newProducts     = [];
            $categories      = [];
        }

        $page_title = 'Accueil';

        ob_start();
        include VIEWS_PATH . '/home/index.php';
        $content = ob_get_clean();

        include VIEWS_PATH . '/layouts/client.php';
    }
}
