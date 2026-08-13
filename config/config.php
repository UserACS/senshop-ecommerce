<?php
/**
 * Fichier: config/config.php
 * Configuration générale de l'application
 * CORRIGÉ: suppression du session_start() ici (géré dans session.php)
 */

// Chargement des variables d'environnement
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Configuration de l'application
define('APP_NAME', $_ENV['APP_NAME'] ?? 'Senshop');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost/senshop');

// Chemins
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Configuration des sessions
define('SESSION_LIFETIME', (int)($_ENV['SESSION_LIFETIME'] ?? 1800));
define('SESSION_NAME', $_ENV['SESSION_NAME'] ?? 'senshop_session');

// Sécurité
define('SECURITY_SALT', $_ENV['SECURITY_SALT'] ?? 'default_salt');
define('CSRF_TOKEN_NAME', $_ENV['CSRF_TOKEN_NAME'] ?? 'csrf_token');

// Configuration email
define('MAIL_HOST', $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com');
define('MAIL_PORT', (int)($_ENV['MAIL_PORT'] ?? 587));
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? '');
define('MAIL_FROM', $_ENV['MAIL_FROM'] ?? 'noreply@senshop.sn');
define('MAIL_FROM_NAME', $_ENV['MAIL_FROM_NAME'] ?? 'Senshop');

// Configuration des paiements
define('WAVE_API_KEY', $_ENV['WAVE_API_KEY'] ?? '');
define('WAVE_API_SECRET', $_ENV['WAVE_API_SECRET'] ?? '');
define('ORANGE_MONEY_API_KEY', $_ENV['ORANGE_MONEY_API_KEY'] ?? '');
define('FREE_MONEY_API_KEY', $_ENV['FREE_MONEY_API_KEY'] ?? '');

// Pagination
define('ITEMS_PER_PAGE', 20);

// Configuration des logs
error_reporting(E_ALL);
ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT_PATH . '/logs/error.log');

// NOTE: session_start() est géré UNIQUEMENT dans config/session.php
// Ne pas appeler session_start() ici pour éviter le conflit de double démarrage

// Helper d'URL
require_once ROOT_PATH . '/src/Helpers/UrlHelper.php';
