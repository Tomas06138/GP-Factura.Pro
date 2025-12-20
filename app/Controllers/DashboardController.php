<?php

namespace App\Controllers;

use PDO;
use PDOException;
use App\Models\EstadisticaMensual;

require_once __DIR__ . '/../Core/config.php';
require_once __DIR__ . '/../Core/auth.php';

class DashboardController
{
    public function index()
    {
        global $pdo;

        require_login();
        require_admin();

        // Check and archive previous month's data if needed
        $this->checkAndArchivePreviousMonth();

        // Get current month and year
        $current_month = date('n');
        $current_year = date('Y');

        // Cargar datos para los cards - SOLO MES ACTUAL
        $total_facturas_mes = $pdo->query("
            SELECT COUNT(*) 
            FROM facturas 
            WHERE MONTH(fecha_emision) = $current_month
            AND YEAR(fecha_emision) = $current_year
        ")->fetchColumn();

        $productos_registrados = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
        $total_clientes = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
        $empresas_registradas = $pdo->query("SELECT COUNT(*) FROM empresas")->fetchColumn();

        // Calculate monthly totals with tax breakdown
        $monthly_stats = $pdo->query("
            SELECT 
                IFNULL(SUM(total), 0) as total_ventas,
                IFNULL(SUM(subtotal), 0) as subtotal_sin_impuestos,
                IFNULL(SUM(impuestos), 0) as total_impuestos
            FROM facturas 
            WHERE MONTH(fecha_emision) = $current_month
            AND YEAR(fecha_emision) = $current_year
        ")->fetch(PDO::FETCH_ASSOC);

        $total_facturado_mes = $monthly_stats['total_ventas'];
        $subtotal_mes = $monthly_stats['subtotal_sin_impuestos'];
        $impuestos_mes = $monthly_stats['total_impuestos'];

        $pagos_usuarios = $pdo->query("SELECT COUNT(*) FROM pagos")->fetchColumn();

        // Obtener resolución vigente
        $resolucion = $pdo->query("SELECT * FROM resolucion_dian WHERE estado = 'activa' LIMIT 1")->fetch(PDO::FETCH_ASSOC);

        $user = current_user();
        if (!$user) {
            cerrar_sesion();
            exit;
        }

        $clientes_registrados = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();

        require_once __DIR__ . '/../Views/dashboard/index.php';
    }

    /**
     * Check if we're in a new month and archive previous month's data
     */
    private function checkAndArchivePreviousMonth()
    {
        global $pdo;

        $current_month = date('n');
        $current_year = date('Y');

        // Calculate previous month
        $previous_month = $current_month - 1;
        $previous_year = $current_year;

        if ($previous_month == 0) {
            $previous_month = 12;
            $previous_year = $current_year - 1;
        }

        // Check if previous month has data and hasn't been archived
        $estadisticaModel = new EstadisticaMensual();

        if (!$estadisticaModel->exists($previous_month, $previous_year)) {
            // Check if there are invoices from previous month
            $previous_month_data = $pdo->query("
                SELECT 
                    COUNT(*) as total_facturas,
                    IFNULL(SUM(total), 0) as total_ventas,
                    IFNULL(SUM(subtotal), 0) as subtotal_sin_impuestos,
                    IFNULL(SUM(impuestos), 0) as total_impuestos
                FROM facturas 
                WHERE MONTH(fecha_emision) = $previous_month
                AND YEAR(fecha_emision) = $previous_year
            ")->fetch(PDO::FETCH_ASSOC);

            // Only archive if there were invoices in that month
            if ($previous_month_data['total_facturas'] > 0) {
                $estadisticaModel->create([
                    'mes' => $previous_month,
                    'anio' => $previous_year,
                    'total_ventas' => $previous_month_data['total_ventas'],
                    'subtotal_sin_impuestos' => $previous_month_data['subtotal_sin_impuestos'],
                    'total_impuestos' => $previous_month_data['total_impuestos'],
                    'total_facturas' => $previous_month_data['total_facturas'],
                    'fecha_cierre' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }
}
