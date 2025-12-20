<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('productos', 'ver')) {
            bloquear();
        }

        $model = new Producto();
        $q = $_GET['q'] ?? null;

        if ($q) {
            $productos = $model->searchByCode($q);
        } else {
            $productos = $model->getAll();
        }

        $categorias = $model->getCategorias();

        // Check permissions for actions
        $puede_crear = tiene_permiso('productos', 'crear');
        $puede_editar = tiene_permiso('productos', 'editar');
        $puede_eliminar = tiene_permiso('productos', 'eliminar');

        // Generate generic next code for the "Add" form if it's on index page
        $nextProductCode = 'PROD-' . mt_rand(100000, 999999);

        $this->view('productos/index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'q' => $q, // Pass search term
            'puede_crear' => $puede_crear,
            'puede_editar' => $puede_editar,
            'puede_eliminar' => $puede_eliminar,
            'nextProductCode' => $nextProductCode
        ]);
    }

    public function create()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('productos', 'crear')) {
            bloquear();
        }

        $model = new Producto();
        $categorias = $model->getCategorias();
        $nextProductCode = 'PROD-' . mt_rand(100000, 999999);
        $this->view('productos/create', ['categorias' => $categorias, 'nextProductCode' => $nextProductCode]);
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('productos', 'crear')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_producto'])) {
            $model = new Producto();
            $model->create($_POST);
            \log_activity('crear', "Creó el producto: " . $_POST['nombre_producto'], 'Productos');
            $this->redirect('/productos');
        }
    }

    public function edit()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('productos', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/productos');
        }

        $model = new Producto();
        $producto = $model->find($id);
        $categorias = $model->getCategorias();

        $this->view('productos/edit', ['producto' => $producto, 'categorias' => $categorias]);
    }

    public function update()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('productos', 'editar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $model = new Producto();
            $model->update($id, $_POST);
            \log_activity('editar', "Actualizó el producto ID: $id", 'Productos');
            $this->redirect('/productos');
        }
    }

    public function delete()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('productos', 'eliminar')) {
            bloquear();
        }

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $model = new Producto();
                $model->delete($id);
                \log_activity('eliminar', "Eliminó el producto ID: $id", 'Productos');
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/productos?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }
        $this->redirect('/productos');
    }
}
