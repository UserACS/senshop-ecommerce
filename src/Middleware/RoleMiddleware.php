<?php
/**
 * Fichier: src/Middleware/RoleMiddleware.php
 * Middleware de vérification des rôles
 */

namespace Senshop\Middleware;

class RoleMiddleware {
    private $allowedRoles = [];
    
    public function __construct($roles) {
        $this->allowedRoles = is_array($roles) ? $roles : [$roles];
    }
    
    public function handle() {
        if (!session_manager()->isLoggedIn()) {
            header('Location: /senshop/login');
            exit;
        }
        
        $userRole = session_manager()->getUserRole();
        
        if (!in_array($userRole, $this->allowedRoles)) {
            header('HTTP/1.0 403 Forbidden');
            echo "Accès refusé - Vous n'avez pas les permissions nécessaires";
            exit;
        }
        
        return true;
    }
}

// Exemple d'utilisation dans web.php
// $router->addMiddleware('/admin/.*', new RoleMiddleware(['admin']));
// $router->addMiddleware('/delivery/.*', new RoleMiddleware(['admin', 'advanced']));