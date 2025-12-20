<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    private $logModel;

    public function __construct()
    {
        require_once __DIR__ . '/../Core/auth.php';
        require_login();

        // Only Superadmin can access
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            $this->redirect('/');
        }

        $this->logModel = new ActivityLog();
    }

    public function index()
    {
        // 1. Lazy Cleanup
        $retention = $this->logModel->getRetentionDays();
        if ($retention > 0) {
            $this->logModel->cleanupOldLogs($retention);
        }

        // 2. Load Logs
        $user = current_user(); // Assuming this helper function is available from auth.php
        $excludeId = $user['id_usuario'] ?? $_SESSION['user_id'] ?? null;

        $logs = $this->logModel->getAll(100, 0, $excludeId);

        $this->view('logs/index', [
            'logs' => $logs,
            'retention' => $retention
        ]);
    }

    public function updateSettings()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $days = (int) ($_POST['retention_days'] ?? 0);

            // Validate allowed values (0, 7, 30, 60)
            if (in_array($days, [0, 7, 30, 60])) {
                $this->logModel->updateRetentionDays($days);

                // Add log for this action
                \log_activity(
                    'Configuración',
                    "Actualizó retención de logs a " . ($days == 0 ? 'Nunca' : "$days días"),
                    'Sistema'
                );
            }
        }

        header('Location: ' . BASE_URL . '/actividad');
        exit;
    }

    // API Endpoint for fetching notifications
    public function getNotifications()
    {
        header('Content-Type: application/json');

        $user = current_user();
        $excludeId = $user['id_usuario'] ?? $_SESSION['user_id'] ?? null;

        $logs = $this->logModel->getUnread(10, $excludeId);
        $count = $this->logModel->getUnreadCount($excludeId);

        echo json_encode([
            'count' => $count,
            'logs' => $logs
        ]);
        exit;
    }

    // API Endpoint to mark all as read
    public function markRead()
    {
        header('Content-Type: application/json');
        $this->logModel->markAllAsRead();
        echo json_encode(['success' => true]);
        exit;
    }
}
