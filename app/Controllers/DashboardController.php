<?php

namespace App\Controllers;

use PDO;
use PDOException;

require_once __DIR__ . '/../Core/config.php';
require_once __DIR__ . '/../Core/auth.php';

class DashboardController
{
    public function index()
    {
        global $pdo;

        require_login();
        require_admin();

        // Cargar datos para los cards
        $total_facturas_mes = $pdo->query("
            SELECT COUNT(*) 
            FROM facturas 
            WHERE MONTH(fecha_emision) = MONTH(NOW()) 
            AND YEAR(fecha_emision) = YEAR(NOW())
        ")->fetchColumn();

        $productos_registrados = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
        $total_clientes = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
        $empresas_registradas = $pdo->query("SELECT COUNT(*) FROM empresas")->fetchColumn();
        $total_facturado_mes = $pdo->query("
            SELECT IFNULL(SUM(total),0) 
            FROM facturas 
            WHERE MONTH(fecha_emision) = MONTH(NOW()) 
            AND YEAR(fecha_emision) = YEAR(NOW())
        ")->fetchColumn();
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
}
