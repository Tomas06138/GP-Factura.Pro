<?php

namespace App\Models;

use App\Core\Database;

class Producto
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        return $this->pdo->query("
            SELECT p.*, c.nombre_categoria
            FROM productos p
            LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
            ORDER BY p.id_producto DESC
        ")->fetchAll();
    }

    public function searchByCode($term)
    {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.nombre_categoria
            FROM productos p
            LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
            WHERE p.codigo_producto LIKE ?
            ORDER BY p.id_producto DESC
        ");
        $stmt->execute(["%$term%"]);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO productos (codigo_producto, nombre_producto, descripcion, precio, stock, tipo, id_categoria)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['codigo_producto'],
            $data['nombre_producto'],
            $data['descripcion'],
            $data['precio'],
            $data['stock'],
            $data['tipo'],
            $data['id_categoria']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE productos 
            SET codigo_producto = ?, nombre_producto = ?, descripcion = ?, precio = ?, stock = ?, tipo = ?, id_categoria = ?
            WHERE id_producto = ?
        ");
        return $stmt->execute([
            $data['codigo_producto'],
            $data['nombre_producto'],
            $data['descripcion'],
            $data['precio'],
            $data['stock'],
            $data['tipo'],
            $data['id_categoria'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
        return $stmt->execute([$id]);
    }

    public function getCategorias()
    {
        return $this->pdo->query("SELECT * FROM categorias ORDER BY nombre_categoria")->fetchAll();
    }
}
