<?php
/**
 * Fichier: src/Middleware/CsrfMiddleware.php
 * Middleware de protection CSRF
 */

namespace Senshop\Middleware;

class CsrfMiddleware {
    public function handle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST[CSRF_TOKEN_NAME] ?? '';
            
            if (!session_manager()->verifyCsrfToken($token)) {
                header('HTTP/1.0 403 Forbidden');
                echo "Token CSRF invalide";
                exit;
            }
        }
        return true;
    }
}