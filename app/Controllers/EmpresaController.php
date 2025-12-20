<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Empresa;

class EmpresaController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('empresas', 'ver')) {
            bloquear();
        }

        $model = new Empresa();
        $q = $_GET['q'] ?? null;

        if ($q) {
            $empresas = $model->searchByNit($q);
        } else {
            $empresas = $model->getAll();
        }

        // Check permission for actions
        $puede_crear = tiene_permiso('empresas', 'crear');
        $puede_editar = tiene_permiso('empresas', 'editar');
        $puede_eliminar = tiene_permiso('empresas', 'eliminar');

        $this->view('empresas/index', [
            'pagos' => null, // Just to avoid notice if view checks generic var, though unlikely
            'empresas' => $empresas,
            'q' => $q, // Pass search term to view
            'puede_crear' => $puede_crear,
            'puede_editar' => $puede_editar,
            'puede_eliminar' => $puede_eliminar
        ]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('empresas', 'crear')) {
            bloquear();
        }

        $this->view('empresas/create');
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('empresas', 'crear')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['razon_social'])) {
            $model = new Empresa();
            $model->create($_POST);
            \log_activity('crear', "Registró una empresa: " . $_POST['razon_social'], 'Empresas');
            $this->redirect('/empresas');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('empresas', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/empresas');
        }

        $model = new Empresa();
        $empresa = $model->getById($id);

        $this->view('empresas/edit', ['empresa' => $empresa]);
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('empresas', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $model = new Empresa();
            $model->update($id, $_POST);
            \log_activity('editar', "Actualizó los datos de la empresa ID: $id", 'Empresas');
            $this->redirect('/empresas');
        }
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('empresas', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model = new Empresa();
                $model->delete($id);
                \log_activity('eliminar', "Eliminó la empresa ID: $id", 'Empresas');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/empresas?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }
        $this->redirect('/empresas');
    }
}
