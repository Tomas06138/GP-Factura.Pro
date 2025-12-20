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

        $id_usuario = $_POST['id_usuario'];
        $permitido = $_POST['permitido'];

        // Ensure modulo and accion are arrays (handle single or multi select just in case, though view sends arrays)
        $modulos = is_array($_POST['modulo']) ? $_POST['modulo'] : [$_POST['modulo']];
        $acciones = is_array($_POST['accion']) ? $_POST['accion'] : [$_POST['accion']];

        $successCount = 0;
        $failCount = 0;

        foreach ($modulos as $modulo) {
            foreach ($acciones as $accion) {
                // Construct data array for model
                $data = [
                    'id_usuario' => $id_usuario,
                    'modulo' => $modulo,
                    'accion' => $accion,
                    'permitido' => $permitido
                ];

                if ($this->permisoModel->crear($data)) {
                    $successCount++;
                } else {
                    $failCount++;
                }
            }
        }

        if ($successCount > 0) {
            \log_activity('crear', "Se crearon $successCount nuevos permisos para el usuario ID: $id_usuario", 'Permisos');
            $this->redirect('/permisos');
        } else {
            die("Error al guardar los permisos. No se pudo crear ninguno.");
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

        \log_activity('editar', "Se actualizó el permiso ID: $id", 'Permisos');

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

        \log_activity('eliminar', "Se eliminó el permiso ID: $id", 'Permisos');

        $this->redirect('/permisos');
    }
}
