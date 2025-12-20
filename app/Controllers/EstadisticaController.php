<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EstadisticaMensual;

class EstadisticaController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';

        if (!tiene_permiso('metodos_pago', 'ver') && !tiene_permiso('facturas', 'ver')) {
            // Fallback
        }

        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $pagoModel = new \App\Models\Pago();

        // Date Filtering Logic
        $rango = $_GET['rango'] ?? 'mes_actual';
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');

        // Handle Presets
        switch ($rango) {
            case 'hoy':
                $fecha_inicio = date('Y-m-d');
                $fecha_fin = date('Y-m-d');
                break;
            case 'ayer':
                $fecha_inicio = date('Y-m-d', strtotime('-1 day'));
                $fecha_fin = date('Y-m-d', strtotime('-1 day'));
                break;
            case 'semana_actual':
                $fecha_inicio = date('Y-m-d', strtotime('monday this week'));
                $fecha_fin = date('Y-m-d', strtotime('sunday this week'));
                break;
            case 'mes_actual':
                $fecha_inicio = date('Y-m-01');
                $fecha_fin = date('Y-m-t');
                break;
            case 'mes_anterior':
                $fecha_inicio = date('Y-m-01', strtotime('first day of last month'));
                $fecha_fin = date('Y-m-t', strtotime('last day of last month'));
                break;
            case 'personalizado':
                // Use input dates
                break;
        }

        // Current Period Stats
        $stats = $pagoModel->getStatsByMethodFiltered($fecha_inicio, $fecha_fin);
        $total_amount = $pagoModel->getTotalAmount($fecha_inicio, $fecha_fin);
        $total_count = $pagoModel->getCountPagos($fecha_inicio, $fecha_fin);

        // Previous Period Stats (Comparison)
        $dias_diferencia = (strtotime($fecha_fin) - strtotime($fecha_inicio)) / (60 * 60 * 24);
        $prev_fecha_fin = date('Y-m-d', strtotime($fecha_inicio . ' -1 day'));
        $prev_fecha_inicio = date('Y-m-d', strtotime($prev_fecha_fin . " - $dias_diferencia days"));

        $prev_total_amount = $pagoModel->getTotalAmount($prev_fecha_inicio, $prev_fecha_fin);

        // Calculate variation
        $variation = 0;
        if ($prev_total_amount > 0) {
            $variation = (($total_amount - $prev_total_amount) / $prev_total_amount) * 100;
        } elseif ($total_amount > 0) {
            $variation = 100; // From 0 to something is 100% growth effectively (or infinite)
        }

        // Drill Down Logic
        $selected_method_id = $_GET['method_id'] ?? null;
        $method_details = null;
        if ($selected_method_id) {
            $method_details = $pagoModel->getPagosByMethod($selected_method_id, $fecha_inicio, $fecha_fin);
        }

        $this->view('estadisticas/index', [
            'stats' => $stats,
            'total_amount' => $total_amount,
            'total_count' => $total_count,
            'variation' => $variation,
            'rango' => $rango,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'method_details' => $method_details,
            'selected_method_id' => $selected_method_id
        ]);
    }
}
