<?php

namespace App\Models;

use App\Core\Database;

class Categoria
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT * FROM categorias ORDER BY nombre_categoria")->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE id_categoria = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO categorias (nombre_categoria) VALUES (?)");
        return $stmt->execute([$data['nombre_categoria']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE categorias SET nombre_categoria = ? WHERE id_categoria = ?");
        return $stmt->execute([$data['nombre_categoria'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?");
        return $stmt->execute([$id]);
    }
}
