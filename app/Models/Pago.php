<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Pago
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    private function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getAll()
    {
        $sql = "
            SELECT p.*, f.numero_factura, m.nombre_metodo, 
                   d.referencia, d.recibido_por, d.banco, d.numero_transaccion,
                   d.banco_origen, d.banco_destino, d.numero_tarjeta, d.titular_tarjeta,
                   d.fecha_expiracion, d.cvv, d.cuotas
            FROM pagos p
            LEFT JOIN facturas f ON p.id_factura = f.id_factura
            LEFT JOIN metodos_pago m ON p.id_metodo = m.id_metodo
            LEFT JOIN detalle_pagos d ON p.id_pago = d.id_pago
            ORDER BY p.id_pago DESC
        ";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByReference($ref)
    {
        $sql = "
            SELECT p.*, f.numero_factura, m.nombre_metodo, 
                   d.referencia, d.recibido_por, d.banco, d.numero_transaccion,
                   d.banco_origen, d.banco_destino, d.numero_tarjeta, d.titular_tarjeta,
                   d.fecha_expiracion, d.cvv, d.cuotas
            FROM pagos p
            LEFT JOIN facturas f ON p.id_factura = f.id_factura
            LEFT JOIN metodos_pago m ON p.id_metodo = m.id_metodo
            LEFT JOIN detalle_pagos d ON p.id_pago = d.id_pago
            WHERE d.referencia LIKE ?
            ORDER BY p.id_pago DESC
        ";
        return $this->query($sql, ["%$ref%"])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "
            SELECT p.*, 
                   d.referencia, d.recibido_por, d.banco, d.numero_transaccion,
                   d.numero_tarjeta, d.titular_tarjeta
            FROM pagos p
            LEFT JOIN detalle_pagos d ON p.id_pago = d.id_pago
            WHERE p.id_pago = ?
        ";
        return $this->query($sql, [$id])->fetch(PDO::FETCH_ASSOC);
    }

    public function getFacturas()
    {
        return $this->query("SELECT id_factura, numero_factura FROM facturas ORDER BY id_factura DESC")->fetchAll();
    }

    public function getLastFactura()
    {
        return $this->query("SELECT id_factura FROM facturas ORDER BY id_factura DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    }

    public function getMetodosPago()
    {
        return $this->query("SELECT id_metodo, nombre_metodo FROM metodos_pago")->fetchAll();
    }

    /**
     * Generate a unique 19-digit payment reference
     * @return string
     */
    public function generateReference()
    {
        $reference = '';
        for ($i = 0; $i < 19; $i++) {
            $reference .= mt_rand(0, 9);
        }
        return $reference;
    }


    public function createPago($data)
    {
        // 'referencia' was removed from here as it likely belongs to details or doesn't exist in pagos table
        $this->query("
            INSERT INTO pagos (id_factura, fecha_pago, monto, metodo_pago, id_metodo)
            VALUES (?, ?, ?, ?, ?)
        ", [
            $data['id_factura'],
            $data['fecha_pago'],
            $data['monto'],
            'efectivo', // Default enum value or map logic needed. We'll rely on id_metodo mainly.
            $data['id_metodo']
        ]);

        return $this->pdo->lastInsertId();
    }

    public function createDetalle($id_pago, $data)
    {
        $this->query("
            INSERT INTO detalle_pagos 
            (id_pago, referencia, recibido_por, banco, numero_transaccion, 
             banco_origen, banco_destino, numero_tarjeta, titular_tarjeta, fecha_expiracion, cvv, cuotas) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $id_pago,
            $data['referencia'] ?? null,
            $data['recibido_por'] ?? null,
            $data['banco'] ?? null,
            $data['numero_transaccion'] ?? null,
            $data['banco_origen'] ?? null,
            $data['banco_destino'] ?? null,
            $data['numero_tarjeta'] ?? null,
            $data['titular_tarjeta'] ?? null,
            $data['fecha_expiracion'] ?? null,
            $data['cvv'] ?? null,
            $data['cuotas'] ?? null
        ]);
    }

    public function updatePago($id, $data)
    {
        $this->query("
            UPDATE pagos 
            SET id_factura=?, fecha_pago=?, monto=?, id_metodo=?
            WHERE id_pago=?
        ", [
            $data['id_factura'],
            $data['fecha_pago'],
            $data['monto'],
            $data['id_metodo'],
            $id
        ]);
    }

    public function detalleExiste($id)
    {
        return $this->query("SELECT id_pago FROM detalle_pagos WHERE id_pago=?", [$id])->fetchColumn();
    }

    public function updateDetalle($id, $data)
    {
        $this->query("
            UPDATE detalle_pagos
            SET referencia=?, recibido_por=?, banco=?, numero_transaccion=?,
                banco_origen=?, banco_destino=?, numero_tarjeta=?, titular_tarjeta=?, 
                fecha_expiracion=?, cvv=?, cuotas=?
            WHERE id_pago=?
        ", [
            $data['referencia'] ?? null,
            $data['recibido_por'] ?? null,
            $data['banco'] ?? null, // 'banco' is used for Card Bank in reference code (case 3)
            $data['numero_transaccion'] ?? null,
            $data['banco_origen'] ?? null,
            $data['banco_destino'] ?? null,
            $data['numero_tarjeta'] ?? null,
            $data['titular_tarjeta'] ?? null,
            $data['fecha_expiracion'] ?? null,
            $data['cvv'] ?? null,
            $data['cuotas'] ?? null,
            $id
        ]);
    }

    public function eliminar($id)
    {
        $this->query("DELETE FROM detalle_pagos WHERE id_pago=?", [$id]);
        $this->query("DELETE FROM pagos WHERE id_pago=?", [$id]);
    }
}
