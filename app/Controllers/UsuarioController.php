<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        // Require permission to view usuarios
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('usuarios', 'ver')) {
            bloquear();
        }

        $model = new Usuario();
        $usuarios = $model->getAll();

        // Check permissions for actions
        $puede_crear = tiene_permiso('usuarios', 'crear');
        $puede_editar = tiene_permiso('usuarios', 'editar');
        $puede_eliminar = tiene_permiso('usuarios', 'eliminar');

        $this->view('usuarios/index', [
            'usuarios' => $usuarios,
            'puede_crear' => $puede_crear,
            'puede_editar' => $puede_editar,
            'puede_eliminar' => $puede_eliminar
        ]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('usuarios', 'crear')) {
            bloquear();
        }

        $this->view('usuarios/create');
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('usuarios', 'crear')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_usuario'])) {
            $model = new Usuario();
            $model->create($_POST);
            \log_activity('crear', "Creó un nuevo usuario: " . $_POST['nombre_usuario'], 'Usuarios');
            $this->redirect('/usuarios');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('usuarios', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/usuarios');
        }

        $model = new Usuario();
        $usuario = $model->find($id);

        $this->view('usuarios/edit', ['usuario' => $usuario]);
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('usuarios', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $model = new Usuario();
            $model->update($id, $_POST);
            \log_activity('editar', "Actualizó al usuario ID: $id", 'Usuarios');
            $this->redirect('/usuarios');
        }
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('usuarios', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model = new Usuario();
                $model->delete($id);
                \log_activity('eliminar', "Eliminó al usuario ID: $id", 'Usuarios');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/usuarios?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }
        $this->redirect('/usuarios');
    }
}
