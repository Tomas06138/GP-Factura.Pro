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

        // Check if user can edit
        $puede_editar = tiene_permiso('resolucion', 'editar');

        $this->view('resolucion/index', [
            'resolucion' => $resolucion,
            'puede_editar' => $puede_editar
        ]);
    }

    public function store()
    {
        require_once __DIR__ . '/../Core/auth.php';
        if (!tiene_permiso('resolucion', 'editar')) {
            bloquear();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Resolucion();
            $resolucion = $model->getActive();
            $id = $resolucion['id_resolucion'] ?? null;
            $model->save($_POST, $id);
            $this->redirect('/resolucion');
        }
    }
}
