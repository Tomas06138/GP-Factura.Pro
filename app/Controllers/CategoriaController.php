<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('categorias', 'ver')) {
            bloquear();
        }

        $model = new Categoria();
        $categorias = $model->getAll();

        // Check permissions for actions
        $puede_crear = tiene_permiso('categorias', 'crear');
        $puede_editar = tiene_permiso('categorias', 'editar');
        $puede_eliminar = tiene_permiso('categorias', 'eliminar');

        $this->view('categorias/index', [
            'categorias' => $categorias,
            'puede_crear' => $puede_crear,
            'puede_editar' => $puede_editar,
            'puede_eliminar' => $puede_eliminar
        ]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('categorias', 'crear')) {
            bloquear();
        }

        $this->view('categorias/create');
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('categorias', 'crear')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_categoria'])) {
            $model = new Categoria();
            $model->create($_POST);
            \log_activity('crear', "Creó la categoría: " . $_POST['nombre_categoria'], 'Categorías');
            $this->redirect('/categorias');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('categorias', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/categorias');
        }

        $model = new Categoria();
        $categoria = $model->find($id);

        $this->view('categorias/edit', ['categoria' => $categoria]);
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('categorias', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $model = new Categoria();
            $model->update($id, $_POST);
            \log_activity('editar', "Actualizó la categoría ID: $id", 'Categorías');
            $this->redirect('/categorias');
        }
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('categorias', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model = new Categoria();
                $model->delete($id);
                \log_activity('eliminar', "Eliminó la categoría ID: $id", 'Categorías');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/categorias?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }
        $this->redirect('/categorias');
    }
}
