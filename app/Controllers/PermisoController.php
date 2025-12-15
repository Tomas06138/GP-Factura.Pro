<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Permiso;

class PermisoController extends Controller
{
    private $permisoModel;

    public function __construct()
    {
        $this->permisoModel = new Permiso();
    }

    // ===========================
    // LISTA DE PERMISOS (SOLO SUPERADMIN)
    // ===========================
    public function index()
    {
        // Solo superadmin puede ver permisos
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede gestionar permisos.');
        }

        $permisos = $this->permisoModel->getAll();
        $this->view('permisos/index', ['permisos' => $permisos]);
    }

    // ===========================
    // FORMULARIO CREAR (SOLO SUPERADMIN)
    // ===========================
    public function create()
    {
        // Solo superadmin puede crear permisos
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede gestionar permisos.');
        }

        $usuarios = $this->permisoModel->obtenerUsuarios();
        $modulos = $this->permisoModel->obtenerModulos();

        $this->view('permisos/crear', [
            'usuarios' => $usuarios,
            'modulos' => $modulos
        ]);
    }

    // ===========================
    // GUARDAR PERMISO (SOLO SUPERADMIN)
    // ===========================
    public function guardar()
    {
        // Solo superadmin puede guardar permisos
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede gestionar permisos.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/permisos');
        }

        $data = $_POST;

        // Try to create the permission and check if it succeeds
        if ($this->permisoModel->crear($data)) {
            $this->redirect('/permisos');
        } else {
            die("Error al guardar el permiso. Por favor verifica los datos.");
        }
    }

    // ===========================
    // FORMULARIO EDITAR (SOLO SUPERADMIN)
    // ===========================
    public function edit($request)
    {
        // Solo superadmin puede editar permisos
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede gestionar permisos.');
        }

        $id = $request['id'] ?? null;
        if (!$id) {
            $this->redirect('/permisos');
        }

        $permiso = $this->permisoModel->buscar($id);
        $usuarios = $this->permisoModel->obtenerUsuarios();
        $modulos = $this->permisoModel->obtenerModulos();

        $this->view('permisos/editar', [
            'permiso' => $permiso,
            'usuarios' => $usuarios,
            'modulos' => $modulos
        ]);
    }

    // ===========================
    // ACTUALIZAR PERMISO (SOLO SUPERADMIN)
    // ===========================
    public function update($request)
    {
        // Solo superadmin puede actualizar permisos
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede gestionar permisos.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/permisos');
        }

        $id = $request['id'];
        $data = $_POST;

        $this->permisoModel->editar($id, $data);

        $this->redirect('/permisos');
    }

    // ===========================
    // ELIMINAR PERMISO (SOLO SUPERADMIN)
    // ===========================
    public function delete($request)
    {
        // Solo superadmin puede eliminar permisos
        if (empty($_SESSION['is_superadmin']) || $_SESSION['is_superadmin'] != 1) {
            die('❌ Acceso denegado. Solo el superadministrador puede gestionar permisos.');
        }

        $id = $request['id'] ?? null;
        if (!$id) {
            $this->redirect('/permisos');
        }

        $this->permisoModel->eliminar($id);
        $this->redirect('/permisos');
    }
}
