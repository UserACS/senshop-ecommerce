<?php
/**
 * Fichier: src/Controllers/AuthController.php
 * Contrôleur d'authentification
 * CORRIGÉ:
 *   1. ob_start() avant tout include pour éviter "headers already sent"
 *   2. Meilleure gestion des erreurs (log détaillé)
 *   3. Le mot de passe du seed est "password" (pas Admin123!)
 */

namespace Senshop\Controllers;

use Senshop\Models\User;
use Senshop\Helpers\SecurityHelper;
use Senshop\Helpers\ValidationHelper;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Affiche le formulaire de connexion
     */
    public function showLogin($params = []) {
        // Si déjà connecté, rediriger
        if (session_manager()->isLoggedIn()) {
            $role = session_manager()->getUserRole();
            if ($role === 'admin' || $role === 'advanced') {
                header('Location: ' . APP_URL . '/admin');
            } else {
                header('Location: ' . APP_URL . '/shop');
            }
            exit;
        }

        $csrf_token = session_manager()->generateCsrfToken();
        $error   = $_SESSION['error']   ?? null;
        $success = $_SESSION['success'] ?? null;
        $errors  = $_SESSION['errors']  ?? [];
        unset($_SESSION['error'], $_SESSION['success'], $_SESSION['errors']);

        $page_title = 'Connexion';

        ob_start();
        include VIEWS_PATH . '/auth/login.php';
        $content = ob_get_clean();

        include VIEWS_PATH . '/layouts/client.php';
    }

    /**
     * Traite la connexion
     */
    public function login($params = []) {
        // Vérification CSRF
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            error_log("LOGIN: Token CSRF invalide. Token reçu: " . ($_POST['csrf_token'] ?? 'VIDE'));
            $_SESSION['error'] = 'Token de sécurité invalide. Veuillez réessayer.';
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        // Validation des données
        $validator = new ValidationHelper($_POST);
        $validator->required('email')->email('email');
        $validator->required('password')->minLength('password', 6);

        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        $email    = SecurityHelper::sanitizeInput($_POST['email']);
        $password = $_POST['password'];

        error_log("LOGIN: tentative pour email=$email");

        // Recherche de l'utilisateur (sans filtre is_active pour voir l'erreur réelle)
        $user = $this->userModel->findByEmailRaw($email);

        if (!$user) {
            error_log("LOGIN: utilisateur non trouvé pour $email");
            $_SESSION['error'] = 'Email ou mot de passe incorrect';
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        // Vérification du mot de passe
        if (!SecurityHelper::verifyPassword($password, $user['password_hash'])) {
            error_log("LOGIN: mot de passe incorrect pour $email");
            $_SESSION['error'] = 'Email ou mot de passe incorrect';
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        if (!$user['is_active']) {
            $_SESSION['error'] = 'Ce compte est désactivé. Contactez l\'administrateur.';
            header('Location: ' . APP_URL . '/login');
            exit;
        }

        // ==== CONNEXION RÉUSSIE ====
        session_regenerate_id(true);

        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_email']  = $user['email'];
        $_SESSION['user_name']   = $user['full_name'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['user_points'] = $user['points'] ?? 0;
        $_SESSION['last_activity'] = time();

        error_log("LOGIN: connexion réussie pour {$user['email']}, rôle={$user['role']}");

        // Mise à jour dernière connexion
        $this->userModel->updateLastLogin($user['id']);

        // Journalisation
        $this->logAudit($user['id'], 'LOGIN', 'USER', $user['id'], ['status' => 'success']);

        // Redirection selon le rôle
        if ($user['role'] === 'admin' || $user['role'] === 'advanced') {
            header('Location: ' . APP_URL . '/admin');
        } else {
            header('Location: ' . APP_URL . '/shop');
        }
        exit;
    }

    /**
     * Affiche le formulaire d'inscription
     */
    public function showRegister($params = []) {
        $csrf_token = session_manager()->generateCsrfToken();
        $error   = $_SESSION['error']   ?? null;
        $errors  = $_SESSION['errors']  ?? [];
        $old     = $_SESSION['old']     ?? [];
        unset($_SESSION['error'], $_SESSION['errors'], $_SESSION['old']);

        $page_title = 'Inscription';

        ob_start();
        include VIEWS_PATH . '/auth/register.php';
        $content = ob_get_clean();

        include VIEWS_PATH . '/layouts/client.php';
    }

    /**
     * Traite l'inscription
     */
    public function register($params = []) {
        if (!session_manager()->verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['error'] = 'Token de sécurité invalide. Veuillez réessayer.';
            header('Location: ' . APP_URL . '/register');
            exit;
        }

        $validator = new ValidationHelper($_POST);
        $validator->required('full_name')->minLength('full_name', 3);
        $validator->required('email')->email('email');
        $validator->required('password')->minLength('password', 6);
        $validator->required('password_confirm');
        $validator->confirm('password', 'password_confirm');
        $validator->required('phone');

        if (!$validator->passes()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old']    = $_POST;
            header('Location: ' . APP_URL . '/register');
            exit;
        }

        $existing = $this->userModel->findByEmailRaw($_POST['email']);
        if ($existing) {
            $_SESSION['error'] = 'Cet email est déjà utilisé';
            header('Location: ' . APP_URL . '/register');
            exit;
        }

        $data = [
            'full_name' => SecurityHelper::sanitizeInput($_POST['full_name']),
            'email'     => SecurityHelper::sanitizeInput($_POST['email']),
            'password'  => $_POST['password'],
            'phone'     => SecurityHelper::sanitizeInput($_POST['phone']),
            'role'      => 'standard'
        ];

        $this->userModel->create($data);

        $_SESSION['success'] = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
        header('Location: ' . APP_URL . '/login');
        exit;
    }

    /**
     * Déconnexion
     */
    public function logout($params = []) {
        $userId = session_manager()->getUserId();
        if ($userId) {
            $this->logAudit($userId, 'LOGOUT', 'USER', $userId, ['status' => 'success']);
        }

        session_manager()->destroy();

        header('Location: ' . APP_URL . '/login');
        exit;
    }

    /**
     * Journalisation des actions
     */
    private function logAudit($userId, $action, $entityType, $entityId, $details = []) {
        try {
            $db = db();
            $ip        = $_SERVER['REMOTE_ADDR']     ?? null;
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

            $db->query(
                "INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address, user_agent)
                 VALUES (:user_id, :action, :entity_type, :entity_id, :details, :ip_address, :user_agent)",
                [
                    'user_id'     => $userId,
                    'action'      => $action,
                    'entity_type' => $entityType,
                    'entity_id'   => $entityId,
                    'details'     => json_encode($details),
                    'ip_address'  => $ip,
                    'user_agent'  => $userAgent
                ]
            );
        } catch (\Exception $e) {
            error_log("Erreur audit_log: " . $e->getMessage());
        }
    }
}
