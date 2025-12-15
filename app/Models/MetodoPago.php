<?php

namespace App\Models;

use App\Core\Database;

class MetodoPago
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT * FROM metodos_pago ORDER BY nombre_metodo")->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM metodos_pago WHERE id_metodo = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO metodos_pago (nombre_metodo) VALUES (?)");
        return $stmt->execute([$data['nombre_metodo']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE metodos_pago SET nombre_metodo = ? WHERE id_metodo = ?");
        return $stmt->execute([$data['nombre_metodo'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM metodos_pago WHERE id_metodo = ?");
        return $stmt->execute([$id]);
    }
}
