<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class ActivityLog
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    private function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Create a new log entry
     */
    public function create($data)
    {
        $sql = "
            INSERT INTO activity_logs (user_id, action, description, module, ip_address, is_read)
            VALUES (?, ?, ?, ?, ?, 0)
        ";

        $this->query($sql, [
            $data['user_id'],
            $data['action'],
            $data['description'],
            $data['module'],
            $data['ip_address'] ?? $_SERVER['REMOTE_ADDR']
        ]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Get unread logs (for notifications)
     */
    public function getUnread($limit = 10, $excludeUserId = null)
    {
        $sql = "
            SELECT l.*, u.nombre_usuario 
            FROM activity_logs l
            LEFT JOIN usuarios u ON l.user_id = u.id_usuario
            WHERE l.is_read = 0
        ";

        $params = [];

        if ($excludeUserId) {
            $sql .= " AND l.user_id != ?";
            $params[] = $excludeUserId;
        }

        $sql .= " ORDER BY l.created_at DESC LIMIT " . (int) $limit;

        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get count of unread logs
     */
    public function getUnreadCount($excludeUserId = null)
    {
        $sql = "SELECT COUNT(*) FROM activity_logs WHERE is_read = 0";
        $params = [];

        if ($excludeUserId) {
            $sql .= " AND user_id != ?";
            $params[] = $excludeUserId;
        }

        return $this->query($sql, $params)->fetchColumn();
    }

    /**
     * Mark all logs as read (or specific ones usually just all for simple notifications)
     */
    public function markAllAsRead()
    {
        $this->query("UPDATE activity_logs SET is_read = 1 WHERE is_read = 0");
    }

    /**
     * Get all logs with pagination filters
     */
    public function getAll($limit = 50, $offset = 0, $excludeUserId = null)
    {
        $sql = "
            SELECT l.*, u.nombre_usuario 
            FROM activity_logs l
            LEFT JOIN usuarios u ON l.user_id = u.id_usuario
        ";

        $params = [];

        if ($excludeUserId) {
            $sql .= " WHERE l.user_id != ?";
            $params[] = $excludeUserId;
        }

        $sql .= " ORDER BY l.created_at DESC LIMIT " . (int) $limit . " OFFSET " . (int) $offset;

        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }
    /**
     * Get retention days setting
     */
    public function getRetentionDays()
    {
        $stmt = $this->query("SELECT valor FROM configuracion WHERE clave = 'log_retention_days'");
        return (int) $stmt->fetchColumn();
    }

    /**
     * Update retention days setting
     */
    public function updateRetentionDays($days)
    {
        $this->query("UPDATE configuracion SET valor = ? WHERE clave = 'log_retention_days'", [$days]);
    }

    /**
     * Cleanup old logs based on retention days
     */
    public function cleanupOldLogs($days)
    {
        if ($days <= 0)
            return; // 0 means Never

        $sql = "DELETE FROM activity_logs WHERE created_at < NOW() - INTERVAL ? DAY";
        $this->query($sql, [$days]);
    }
}
