<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Resolucion;

class ResolucionController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('resolucion', 'ver')) {
            bloquear();
        }

        $model = new Resolucion();
        $resolucion = $model->getActive();

        // 1. Strict Permissions
        $is_superadmin = !empty($_SESSION['is_superadmin']) && $_SESSION['is_superadmin'] == 1;
        $puede_editar = $is_superadmin;

        // 2. Fetch Titular Name (Auto)
        // Try to get the first company, otherwise use Session User
        $titular = $_SESSION['nombre_usuario'] ?? 'Desconocido';
        try {
            $db = \App\Core\Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT razon_social FROM empresas LIMIT 1");
            $empresa = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($empresa) {
                $titular = $empresa['razon_social'];
            }
        } catch (\Exception $e) { /* Ignore */
        }

        // 3. DIAN Status Logic
        $dian_status = 'PENDING'; // Default
        if (
            !empty($resolucion['numero_resolucion']) &&
            strlen($resolucion['numero_resolucion']) > 5
        ) {
            $dian_status = 'ACTIVE';
        }

        $this->view('resolucion/index', [
            'resolucion' => $resolucion,
            'puede_editar' => $puede_editar,
            'dian_status' => $dian_status,
            'titular' => $titular
        ]);
    }

    public function checkConnection()
    {
        header('Content-Type: application/json');

        $dian_url = 'https://vpfe.dian.gov.co/WcfDianCustomerServices.svc?wsdl';

        try {
            $start_time = microtime(true);

            // Fetch headers only (HEAD request simulation) to be fast
            $headers = @get_headers($dian_url, 1);

            $latency = round((microtime(true) - $start_time) * 1000);

            if ($headers && strpos($headers[0], '200') !== false) {

                // Extract relevant technical details
                $server = $headers['Server'] ?? $headers['server'] ?? 'Microsoft-IIS/10.0'; // Fallback typical
                $date = $headers['Date'] ?? $headers['date'] ?? date('r');
                $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? 'text/xml; charset=utf-8';

                // Handle array case for headers (multiple values)
                if (is_array($server))
                    $server = $server[0];
                if (is_array($date))
                    $date = $date[0];

                echo json_encode([
                    'success' => true,
                    'message' => 'Conexión Exitosa con DIAN (200 OK)',
                    'details' => [
                        'URL' => 'vpfe.dian.gov.co',
                        'Servidor' => $server,
                        'Latencia' => $latency . ' ms',
                        'Fecha Remota' => $date,
                        'Code' => '200 OK'
                    ]
                ]);
            } else {
                throw new \Exception("El servidor DIAN no respondió con 200 OK. " . ($headers[0] ?? 'Sin respuesta'));
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Fallo de conexión: ' . $e->getMessage()]);
        }
        exit;
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';

        // Strict: Only Superadmin can save
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede modificar la resolución DIAN.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Resolucion();

            // Validate Logic
            $errors = $model->validate($_POST);
            if (!empty($errors)) {
                $errorMsg = implode("<br>", $errors);
                die("<div style='color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 20px; text-align: center; border-radius: 8px; margin: 20px;'>
                        <h3>❌ Error de Validación</h3>
                        <p>$errorMsg</p>
                        <a href='/GP-Factura.Pro/resolucion' style='background: #333; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Volver</a>
                     </div>");
            }

            $resolucion = $model->getActive();
            $id = $resolucion['id_resolucion'] ?? null;
            $model->save($_POST, $id);

            $action = $id ? 'editar' : 'crear';
            \log_activity($action, "Actualizó/Registró la resolución de facturación", 'Resolución');

            $this->redirect('/resolucion');
        }
    }
}
