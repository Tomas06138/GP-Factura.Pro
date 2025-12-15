<?php

namespace App\Controllers;

use PDO;

require_once __DIR__ . '/../Core/config.php';
require_once __DIR__ . '/../Core/auth.php';

class ClienteController
{
    public function index()
    {
        global $pdo;

        require_login();
        exigir_permiso('Clientes');

        // Obtener clientes con usuarios
        $clientes = $pdo->query("
SELECT c.*, u.nombre_usuario
FROM clientes c
LEFT JOIN usuarios u ON c.id_usuario = u.id_usuario
ORDER BY c.id_cliente DESC
")->fetchAll();

        // Traer usuarios para el select
        $usuarios = $pdo->query("SELECT * FROM usuarios WHERE rol != 'admin' ORDER BY nombre_usuario")->fetchAll();

        require_once __DIR__ . '/../Views/clientes/index.php';
    }

    public function store()
    {
        global $pdo;

        require_login();
        exigir_permiso('Clientes', 'editar');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_cliente'])) {
            $stmt = $pdo->prepare("
INSERT INTO clientes (id_usuario, tipo_doc, numero_doc, nombre_cliente, direccion, telefono, email)
VALUES (?, ?, ?, ?, ?, ?, ?)
");
            $stmt->execute([
                $_POST['id_usuario'] ?: null,
                $_POST['tipo_doc'] ?? '',
                $_POST['numero_doc'] ?? '',
                $_POST['nombre_cliente'],
                $_POST['direccion'] ?? '',
                $_POST['telefono'] ?? '',
                $_POST['email'] ?? ''
            ]);

            header('Location: /GP-Factura.Pro/clientes');
            exit;
        }
    }

    public function edit()
    {
        global $pdo;

        require_login();
        exigir_permiso('Clientes', 'editar');

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /GP-Factura.Pro/clientes');
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        $usuarios = $pdo->query("SELECT * FROM usuarios WHERE rol != 'admin' ORDER BY nombre_usuario")->fetchAll();

        require_once __DIR__ . '/../Views/clientes/edit.php';
    }

    public function update()
    {
        global $pdo;

        require_login();
        exigir_permiso('Clientes', 'editar');

        $id = $_POST['id_cliente'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $stmt = $pdo->prepare("
UPDATE clientes
SET id_usuario = ?, tipo_doc = ?, numero_doc = ?, nombre_cliente = ?,
direccion = ?, telefono = ?, email = ?
WHERE id_cliente = ?
");
            $stmt->execute([
                $_POST['id_usuario'] ?: null,
                $_POST['tipo_doc'] ?? '',
                $_POST['numero_doc'] ?? '',
                $_POST['nombre_cliente'],
                $_POST['direccion'] ?? '',
                $_POST['telefono'] ?? '',
                $_POST['email'] ?? '',
                $id
            ]);

            header('Location: /GP-Factura.Pro/clientes');
            exit;
        }
    }

    public function delete()
    {
        global $pdo;

        require_login();
        exigir_permiso('Clientes', 'eliminar');

        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                $stmt = $pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?");
                $stmt->execute([$id]);
            } catch (\PDOException $e) {
                if ($e->getCode() == '23000' && strpos($e->getMessage(), '1451') !== false) {
                    header('Location: ' . BASE_URL . '/clientes?error=constraint_violation');
                    exit;
                }
                throw $e;
            }
        }

        header('Location: /GP-Factura.Pro/clientes');
        exit;
    }

    public function create()
    {
        // Redirect to index since form is on the same page
        header('Location: /GP-Factura.Pro/clientes');
        exit;
    }
}