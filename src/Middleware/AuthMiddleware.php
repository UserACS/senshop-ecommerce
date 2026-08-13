<?php
/**
 * Fichier: src/Middleware/AuthMiddleware.php
 * Middleware d'authentification
 */

namespace Senshop\Middleware;

class AuthMiddleware {
    public function handle() {
        if (!session_manager()->isLoggedIn()) {
            header('Location: /senshop/login');
            exit;
        }
        return true;
    }
}

// Ajout au routeur (dans web.php)
// $router->addMiddleware('/admin/.*', 'AuthMiddleware');
// $router->addMiddleware('/profile', 'AuthMiddleware');