<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\MetodoPago;

class MetodoPagoController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('metodos_pago', 'ver')) {
            bloquear();
        }

        $model = new MetodoPago();
        $metodos = $model->getAll();

        // Check permissions for actions
        $puede_crear = tiene_permiso('metodos_pago', 'crear');
        $puede_editar = tiene_permiso('metodos_pago', 'editar');
        $puede_eliminar = tiene_permiso('metodos_pago', 'eliminar');

        $this->view('metodos_pago/index', [
            'metodos' => $metodos,
            'puede_crear' => $puede_crear,
            'puede_editar' => $puede_editar,
            'puede_eliminar' => $puede_eliminar
        ]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('metodos_pago', 'crear')) {
            bloquear();
        }

        $this->view('metodos_pago/create');
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('metodos_pago', 'crear')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_metodo'])) {
            $model = new MetodoPago();
            $model->create($_POST);
            \log_activity('crear', "Creó el método de pago: " . $_POST['nombre_metodo'], 'Métodos de Pago');
            $this->redirect('/metodos-pago');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('metodos_pago', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/metodos-pago');
        }

        $model = new MetodoPago();
        $metodo = $model->find($id);

        $this->view('metodos_pago/edit', ['metodo' => $metodo]);
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('metodos_pago', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $model = new MetodoPago();
            $model->update($id, $_POST);
            \log_activity('editar', "Actualizó el método de pago ID: $id", 'Métodos de Pago');
            $this->redirect('/metodos-pago');
        }
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('metodos_pago', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model = new MetodoPago();
                $model->delete($id);
                \log_activity('eliminar', "Eliminó el método de pago ID: $id", 'Métodos de Pago');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/metodos-pago?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }
        $this->redirect('/metodos-pago');
    }
}
