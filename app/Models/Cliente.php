<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Cliente
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT c.*, u.nombre_usuario 
            FROM clientes c
            LEFT JOIN usuarios u ON c.id_usuario = u.id_usuario
            ORDER BY c.id_cliente DESC
        ");
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO clientes (id_usuario, tipo_doc, numero_doc, nombre_cliente, direccion, telefono, email)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['id_usuario'] ?: null,
            $data['tipo_doc'] ?? '',
            $data['numero_doc'] ?? '',
            $data['nombre_cliente'],
            $data['direccion'] ?? '',
            $data['telefono'] ?? '',
            $data['email'] ?? ''
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE clientes 
            SET id_usuario = ?, tipo_doc = ?, numero_doc = ?, nombre_cliente = ?, direccion = ?, telefono = ?, email = ?
            WHERE id_cliente = ?
        ");
        return $stmt->execute([
            $data['id_usuario'] ?: null,
            $data['tipo_doc'] ?? '',
            $data['numero_doc'] ?? '',
            $data['nombre_cliente'],
            $data['direccion'] ?? '',
            $data['telefono'] ?? '',
            $data['email'] ?? '',
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?");
        return $stmt->execute([$id]);
    }

    public function getUsuarios()
    {
        return $this->pdo->query("SELECT * FROM usuarios WHERE rol != 'admin' ORDER BY nombre_usuario")->fetchAll();
    }
}
