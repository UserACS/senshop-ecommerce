<?php
/**
 * Fichier: public/index.php
 * Point d'entrée de l'application
 * CORRIGÉ:
 *   1. ob_start() en tout premier pour éviter "headers already sent"
 *   2. Ordre de chargement: config AVANT session (les constantes doivent exister)
 *   3. Le routeur n'appelle plus echo sur le retour du contrôleur
 *      (les contrôleurs gèrent eux-mêmes l'affichage)
 */

// Démarrer le buffer de sortie EN PREMIER pour que header() fonctionne toujours
ob_start();

// Chargement de l'autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// 1. Config générale en premier (définit les constantes SESSION_NAME, etc.)
require_once __DIR__ . '/../config/config.php';

// 2. Base de données
require_once __DIR__ . '/../config/database.php';

// 3. Session en dernier (a besoin des constantes de config)
require_once __DIR__ . '/../config/session.php';

// Initialiser le SessionManager dès le début
session_manager();

// ===== ROUTEUR SIMPLE =====
class Router {
    private $routes = [];

    public function add($method, $path, $handler) {
        // Convertir {id} en groupe nommé regex
        $path = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_-]+)', $path);
        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => $path,
            'handler' => $handler
        ];
    }

    public function dispatch() {
        $method = strtoupper($_SERVER['REQUEST_METHOD']);
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Normaliser l'URI : supprimer le préfixe /senshop si présent
        if (strpos($uri, '/senshop/public') === 0) {
            $uri = substr($uri, strlen('/senshop/public'));
        } elseif (strpos($uri, '/senshop') === 0) {
            $uri = substr($uri, strlen('/senshop'));
        }

        if ($uri === '' || $uri === false) {
            $uri = '/';
        }

        // Debug (désactiver en production)
        error_log("=== ROUTER DEBUG ===");
        error_log("URI: " . $uri);
        error_log("Method: " . $method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            $pattern = '#^' . $route['path'] . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                [$controller, $methodName] = explode('@', $route['handler']);
                $controllerClass = "Senshop\\Controllers\\$controller";

                if (!class_exists($controllerClass)) {
                    error_log("Classe introuvable: $controllerClass");
                    http_response_code(500);
                    echo "Erreur interne: contrôleur introuvable.";
                    return;
                }

                if (!method_exists($controllerClass, $methodName)) {
                    error_log("Méthode introuvable: $methodName dans $controllerClass");
                    http_response_code(500);
                    echo "Erreur interne: méthode introuvable.";
                    return;
                }

                $instance = new $controllerClass();
                // Les contrôleurs affichent directement le HTML, pas de return
                $instance->$methodName($params);
                return;
            }
        }

        http_response_code(404);
        echo "<h1>404 - Page non trouvée</h1><p>URI: " . htmlspecialchars($uri) . "</p>";
    }
}

// Création du routeur
$router = new Router();

// Chargement des routes
require_once __DIR__ . '/../routes/web.php';

// Dispatch
$router->dispatch();

// Vider le buffer
ob_end_flush();
