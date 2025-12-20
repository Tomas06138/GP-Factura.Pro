<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pago;
use App\Models\Resolucion;

class PagoController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('pagos', 'ver')) {
            bloquear();
        }

        $model = new Pago();
        $q = $_GET['q'] ?? null;

        if ($q) {
            $pagos = $model->searchByReference($q);
        } else {
            $pagos = $model->getAll();
        }

        $this->view('pagos/index', ['pagos' => $pagos, 'q' => $q]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('pagos', 'crear')) {
            bloquear();
        }

        $model = new Pago();
        $facturas = $model->getFacturas();
        $metodos = $model->getMetodosPago();

        $resolucionModel = new Resolucion();
        $resolucion = $resolucionModel->getActive();
        $nextReference = '';
        $id_resolucion = null;

        if ($resolucion) {
            // Use resolution if strictly required, but user asked specifically for 19-digit reference "hazlo asi".
            // Assuming this replaces the resolution-based logic for the reference field specifically, 
            // OR only if resolution doesn't provide a formatted ref? 
            // Usually reference in payments is unique. 
            // I will provide the 19 digit number as requested.
            // $nextReference = $resolucion['prefijo'] . '-' . ($resolucion['consecutivo_actual'] + 1);
            // User Request: "la referencia es un numero de 19 digitos".
            $nextReference = '';
            for ($i = 0; $i < 19; $i++) {
                $nextReference .= mt_rand(0, 9);
            }
            $id_resolucion = $resolucion['id_resolucion'];
        } else {
            $nextReference = '';
            for ($i = 0; $i < 19; $i++) {
                $nextReference .= mt_rand(0, 9);
            }
            for ($i = 0; $i < 19; $i++) {
                $nextReference .= mt_rand(0, 9);
            }
        }

        // Generate Automatic Transaction Number (e.g., TRX-123456789)
        $nextTransactionNumber = 'TRX-' . mt_rand(100000000, 999999999);

        // AUTO-SELECT INVOICE LOGIC:
        // Use provided id_factura from GET, or find the last created invoice
        $selected_factura_id = $_GET['id_factura'] ?? null;
        if (!$selected_factura_id) {
            $lastFactura = $model->getLastFactura();
            if ($lastFactura) {
                $selected_factura_id = $lastFactura['id_factura'];
            }
        }

        $this->view('pagos/create', compact('facturas', 'metodos', 'nextReference', 'id_resolucion', 'selected_factura_id', 'nextTransactionNumber'));
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('pagos', 'crear')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Pago();
            $id_pago = $model->createPago($_POST);
            $model->createDetalle($id_pago, $_POST);

            // Increment Resolution if used
            if (!empty($_POST['id_resolucion'])) {
                (new Resolucion())->incrementCurrent($_POST['id_resolucion']);
            }

            \log_activity('crear', "Registró un pago (ID: $id_pago)", 'Pagos');

            $this->redirect('/pagos');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('pagos', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/pagos');
        }

        $model = new Pago();
        $pago = $model->getById($id);
        $facturas = $model->getFacturas();
        $metodos = $model->getMetodosPago();

        // Generate Automatic Transaction Number (e.g., TRX-123456789)
        $nextTransactionNumber = 'TRX-' . mt_rand(100000000, 999999999);

        $this->view('pagos/edit', compact('pago', 'facturas', 'metodos', 'nextTransactionNumber'));
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('pagos', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $model = new Pago();
            $model->updatePago($id, $_POST);

            if ($model->detalleExiste($id)) {
                $model->updateDetalle($id, $_POST);
                $model->createDetalle($id, $_POST);
            }

            \log_activity('editar', "Actualizó el pago ID: $id", 'Pagos');

            $this->redirect('/pagos');
        }
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('pagos', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model = new Pago();
                $model->eliminar($id);
                \log_activity('eliminar', "Eliminó el pago ID: $id", 'Pagos');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/pagos?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }

        $this->redirect('/pagos');
    }
}
