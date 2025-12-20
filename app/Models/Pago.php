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
        $sql = "
            SELECT f.id_factura, f.numero_factura, f.total, c.nombre_cliente
            FROM facturas f
            LEFT JOIN clientes c ON f.id_cliente = c.id_cliente
            ORDER BY f.id_factura DESC
        ";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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

    public function getStatsByMethodFiltered($startDate = null, $endDate = null)
    {
        $sql = "
            SELECT m.id_metodo, m.nombre_metodo, COUNT(p.id_pago) as total_pagos, IFNULL(SUM(p.monto), 0) as total_monto
            FROM metodos_pago m
            LEFT JOIN pagos p ON m.id_metodo = p.id_metodo
        ";

        $params = [];
        $conditions = [];

        if ($startDate) {
            $conditions[] = "p.fecha_pago >= ?";
            $params[] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $conditions[] = "p.fecha_pago <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        if (!empty($conditions)) {
            $sql .= " AND " . implode(" AND ", $conditions);
        }

        $sql .= " GROUP BY m.id_metodo, m.nombre_metodo ORDER BY total_monto DESC";

        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalAmount($startDate = null, $endDate = null)
    {
        $sql = "SELECT IFNULL(SUM(monto), 0) FROM pagos";
        $params = [];
        $conditions = [];

        if ($startDate) {
            $conditions[] = "fecha_pago >= ?";
            $params[] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $conditions[] = "fecha_pago <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        return $this->query($sql, $params)->fetchColumn();
    }

    public function getCountPagos($startDate = null, $endDate = null)
    {
        $sql = "SELECT COUNT(*) FROM pagos";
        $params = [];
        $conditions = [];

        if ($startDate) {
            $conditions[] = "fecha_pago >= ?";
            $params[] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $conditions[] = "fecha_pago <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        return $this->query($sql, $params)->fetchColumn();
    }

    public function getPagosByMethod($methodId, $startDate = null, $endDate = null)
    {
        $sql = "
            SELECT p.*, f.numero_factura, c.nombre_cliente, u.nombre_usuario
            FROM pagos p
            LEFT JOIN facturas f ON p.id_factura = f.id_factura
            LEFT JOIN clientes c ON f.id_cliente = c.id_cliente
            LEFT JOIN usuarios u ON f.id_usuario = u.id_usuario
            WHERE p.id_metodo = ?
        ";

        $params = [$methodId];

        if ($startDate) {
            $sql .= " AND p.fecha_pago >= ?";
            $params[] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $sql .= " AND p.fecha_pago <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        $sql .= " ORDER BY p.fecha_pago DESC";

        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminar($id)
    {
        $this->query("DELETE FROM detalle_pagos WHERE id_pago=?", [$id]);
        $this->query("DELETE FROM pagos WHERE id_pago=?", [$id]);
    }
}
