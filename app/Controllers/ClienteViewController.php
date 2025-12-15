<?php

namespace App\Controllers;

use PDO;

require_once __DIR__ . '/../Core/config.php';
require_once __DIR__ . '/../Core/auth.php';

class ClienteViewController
{
    public function facturas()
    {
        global $pdo;

        require_login();
        require_cliente();

        $id_usuario = $_SESSION['id_usuario'];

        // Obtener facturas del usuario actual
        $stmt = $pdo->prepare("
            SELECT f.*, u.nombre_usuario, c.nombre_cliente as cliente_nombre
            FROM facturas f
            LEFT JOIN usuarios u ON f.id_usuario = u.id_usuario
            LEFT JOIN clientes c ON f.id_cliente = c.id_cliente
            WHERE f.id_usuario = ?
            ORDER BY f.fecha_emision DESC
        ");
        $stmt->execute([$id_usuario]);
        $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $user = current_user();

        require_once __DIR__ . '/../Views/cliente/facturas_cliente.php';
    }
}