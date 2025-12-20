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
            $sql = "UPDATE resolucion_dian 
                    SET 
                        numero_resolucion = ?,
                        prefijo = ?,
                        clave_tecnica = ?,
                        consecutivo_inicial = ?,
                        consecutivo_final = ?,
                        consecutivo_actual = ?,
                        fecha_resolucion = ?,
                        fecha_vencimiento = ?
                    WHERE id_resolucion = ?";
            $params = [
                $data['numero_resolucion'],
                $data['prefijo'],
                $data['clave_tecnica'] ?? null,
                $data['consecutivo_inicial'],
                $data['consecutivo_final'],
                $data['consecutivo_actual'],
                $data['fecha_resolucion'],
                $data['fecha_vencimiento'],
                $id
            ];
        } else {
            // Create
            $sql = "INSERT INTO resolucion_dian 
                    (numero_resolucion, prefijo, clave_tecnica, consecutivo_inicial, consecutivo_final, consecutivo_actual, fecha_resolucion, fecha_vencimiento, estado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'activa')";
            $params = [
                $data['numero_resolucion'],
                $data['prefijo'],
                $data['clave_tecnica'] ?? null,
                $data['consecutivo_inicial'],
                $data['consecutivo_final'],
                $data['consecutivo_actual'],
                $data['fecha_resolucion'],
                $data['fecha_vencimiento']
            ];
        }

        return $this->pdo->prepare($sql)->execute($params);
    }

    public function validate($data)
    {
        $errors = [];

        if ((int) $data['consecutivo_final'] <= (int) $data['consecutivo_inicial']) {
            $errors[] = "El consecutivo final debe ser MAYOR al inicial.";
        }

        if ((int) $data['consecutivo_actual'] < (int) $data['consecutivo_inicial'] || (int) $data['consecutivo_actual'] > (int) $data['consecutivo_final']) {
            $errors[] = "El consecutivo actual debe estar dentro del rango (Inicial - Final).";
        }

        if (strtotime($data['fecha_vencimiento']) <= strtotime($data['fecha_resolucion'])) {
            $errors[] = "La fecha de vencimiento debe ser posterior a la fecha de resolución.";
        }

        return $errors;
    }

    public function incrementCurrent($id)
    {
        $this->pdo->prepare("UPDATE resolucion_dian SET consecutivo_actual = consecutivo_actual + 1 WHERE id_resolucion = ?")->execute([$id]);
    }
}
