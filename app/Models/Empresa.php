<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Empresa
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT * FROM empresas ORDER BY id_empresa DESC")->fetchAll();
    }

    public function searchByNit($term)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas WHERE nit LIKE ? ORDER BY id_empresa DESC");
        $stmt->execute(["%$term%"]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas WHERE id_empresa = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO empresas (nit, razon_social, direccion, telefono, email) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nit'],
            $data['razon_social'],
            $data['direccion'],
            $data['telefono'],
            $data['email']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE empresas SET nit = ?, razon_social = ?, direccion = ?, telefono = ?, email = ? WHERE id_empresa = ?");
        return $stmt->execute([
            $data['nit'],
            $data['razon_social'],
            $data['direccion'],
            $data['telefono'],
            $data['email'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM empresas WHERE id_empresa = ?");
        return $stmt->execute([$id]);
    }
}
