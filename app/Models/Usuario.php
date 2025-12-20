<?php

namespace App\Models;

use App\Core\Database;

class Usuario
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT * FROM usuarios ORDER BY id_usuario DESC")->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nombre_usuario, email, password, rol) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $data['nombre_usuario'],
            $data['email'],
            $password,
            $data['rol']
        ]);
    }

    public function update($id, $data)
    {
        // Check if password is provided
        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE usuarios SET nombre_usuario = ?, email = ?, rol = ?, password = ? WHERE id_usuario = ?");
            return $stmt->execute([
                $data['nombre_usuario'],
                $data['email'],
                $data['rol'],
                $password,
                $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE usuarios SET nombre_usuario = ?, email = ?, rol = ? WHERE id_usuario = ?");
            return $stmt->execute([
                $data['nombre_usuario'],
                $data['email'],
                $data['rol'],
                $id
            ]);
        }
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        return $stmt->execute([$id]);
    }

    public function getAdminsExcept($id)
    {
        $stmt = $this->pdo->prepare("SELECT id_usuario, nombre_usuario, email, rol, is_superadmin FROM usuarios WHERE rol='admin' AND id_usuario != ?");
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }
    public function updateProfile($id, $data)
    {
        $fields = [];
        $params = [];

        if (isset($data['descripcion'])) {
            $fields[] = "descripcion = ?";
            $params[] = $data['descripcion'];
        }

        if (isset($data['avatar'])) {
            $fields[] = "avatar = ?";
            $params[] = $data['avatar'];
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id_usuario = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
}
