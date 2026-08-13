<?php
/**
 * Fichier: config/session.php
 * Gestion sécurisée des sessions
 * CORRIGÉ: ini_set() et session_name() AVANT session_start()
 */

class SessionManager {
    private static $instance = null;
    private $lifetime;
    private $name;

    private function __construct() {
        $this->lifetime = defined('SESSION_LIFETIME') ? SESSION_LIFETIME : 1800;
        $this->name     = defined('SESSION_NAME')    ? SESSION_NAME    : 'senshop_session';

        // Configurer uniquement si la session n'est pas encore démarrée
        if (session_status() === PHP_SESSION_NONE) {
            // Ces ini_set() DOIVENT être appelés AVANT session_start()
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure',  isset($_SERVER['HTTPS']) ? 1 : 0);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.gc_maxlifetime', $this->lifetime);
            ini_set('session.cookie_samesite', 'Lax');

            session_name($this->name);
            session_start();
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public function remove($key) {
        unset($_SESSION[$key]);
    }

    public function has($key) {
        return isset($_SESSION[$key]);
    }

    public function destroy() {
        $_SESSION = [];
        session_destroy();

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '',
                time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
    }

    public function isLoggedIn() {
        return $this->has('user_id') && $this->has('user_role');
    }

    public function getUserId() {
        return $this->get('user_id');
    }

    public function getUserRole() {
        return $this->get('user_role');
    }

    public function hasRole($role) {
        return $this->get('user_role') === $role;
    }

    public function regenerateId() {
        session_regenerate_id(true);
    }

    public function checkTimeout() {
        if ($this->has('last_activity')) {
            $inactive = time() - $this->get('last_activity');
            if ($inactive > $this->lifetime) {
                $this->destroy();
                return false;
            }
        }
        $this->set('last_activity', time());
        return true;
    }

    public function generateCsrfToken() {
        $token = bin2hex(random_bytes(32));
        $this->set(CSRF_TOKEN_NAME, $token);
        return $token;
    }

    public function verifyCsrfToken($token) {
        if (!$this->has(CSRF_TOKEN_NAME)) {
            return false;
        }
        return hash_equals($this->get(CSRF_TOKEN_NAME), $token);
    }
}

function session_manager() {
    return SessionManager::getInstance();
}
