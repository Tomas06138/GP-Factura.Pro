<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Resolucion
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getActive()
    {
        return $this->pdo->query("
            SELECT *
            FROM resolucion_dian
            WHERE estado = 'activa'
            LIMIT 1
        ")->fetch(PDO::FETCH_ASSOC);
    }

    public function save($data, $id = null)
    {
        if ($id) {
            // Update
            $stmt = $this->pdo->prepare("
                UPDATE resolucion_dian 
                SET 
                    numero_resolucion = ?,
                    prefijo = ?,
                    consecutivo_inicial = ?,
                    consecutivo_final = ?,
                    consecutivo_actual = ?,
                    fecha_resolucion = ?,
                    fecha_vencimiento = ?
                WHERE id_resolucion = ?
            ");
            return $stmt->execute([
                $data['numero_resolucion'],
                $data['prefijo'],
                $data['consecutivo_inicial'],
                $data['consecutivo_final'],
                $data['consecutivo_actual'],
                $data['fecha_resolucion'],
                $data['fecha_vencimiento'],
                $id
            ]);
        } else {
            // Create
            $stmt = $this->pdo->prepare("
                INSERT INTO resolucion_dian 
                    (numero_resolucion, prefijo, consecutivo_inicial, consecutivo_final, consecutivo_actual, fecha_resolucion, fecha_vencimiento, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'activa')
            ");
            return $stmt->execute([
                $data['numero_resolucion'],
                $data['prefijo'],
                $data['consecutivo_inicial'],
                $data['consecutivo_final'],
                $data['consecutivo_actual'],
                $data['fecha_resolucion'],
                $data['fecha_vencimiento']
            ]);
        }
    }

    public function incrementCurrent($id)
    {
        $this->pdo->prepare("UPDATE resolucion_dian SET consecutivo_actual = consecutivo_actual + 1 WHERE id_resolucion = ?")->execute([$id]);
    }
}
