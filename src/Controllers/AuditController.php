<?php
/**
 * Fichier: src/Controllers/AuditController.php
 * Contrôleur du journal d'audit
 */

namespace Senshop\Controllers;

use Senshop\Models\AuditLog;
use Senshop\Helpers\SecurityHelper;

class AuditController {
    private $auditModel;
    
    public function __construct() {
        $this->auditModel = new AuditLog();
    }
    
    /**
     * Journal d'audit (admin)
     */
    public function index() {
        if (session_manager()->getUserRole() !== 'admin') {
            header('HTTP/1.0 403 Forbidden');
            exit;
        }
        
        $page = $_GET['page'] ?? 1;
        $action = $_GET['action'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';
        
        $filters = [
            'action' => $action,
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ];
        
        $logs = $this->auditModel->getLogs($page, ITEMS_PER_PAGE, $filters);
        $total = $this->auditModel->count($filters);
        $totalPages = ceil($total / ITEMS_PER_PAGE);
        
        ob_start();
        include VIEWS_PATH . '/admin/audit.php';
        $content = ob_get_clean();
        
        include VIEWS_PATH . '/layouts/admin.php';
    }
}