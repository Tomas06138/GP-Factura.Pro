<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Factura
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        return $this->pdo->query("
            SELECT 
                f.*, 
                e.razon_social AS empresa, 
                c.nombre_cliente AS cliente,
                GROUP_CONCAT(p.nombre_producto SEPARATOR ', ') AS productos,
                SUM(df.cantidad) AS cantidad_total
            FROM facturas f
            LEFT JOIN empresas e ON e.id_empresa = f.id_empresa
            LEFT JOIN clientes c ON c.id_cliente = f.id_cliente
            LEFT JOIN detalle_factura df ON df.id_factura = f.id_factura
            LEFT JOIN productos p ON p.id_producto = df.id_producto
            GROUP BY f.id_factura
            ORDER BY f.id_factura DESC
        ")->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM facturas WHERE id_factura = ?");
        $stmt->execute([$id]);
        $factura = $stmt->fetch();

        if ($factura) {
            // Get details
            $stmtDetails = $this->pdo->prepare("
                SELECT df.*, p.nombre_producto 
                FROM detalle_factura df
                JOIN productos p ON df.id_producto = p.id_producto
                WHERE df.id_factura = ?
            ");
            $stmtDetails->execute([$id]);
            $factura['detalles'] = $stmtDetails->fetchAll();
        }

        return $factura;
    }

    public function create($data, $detalles, $impuestosData = [])
    {
        try {
            $this->pdo->beginTransaction();

            // Insert Factura
            $stmt = $this->pdo->prepare("
                INSERT INTO facturas 
                (numero_factura, id_empresa, id_cliente, id_usuario, fecha_emision, subtotal, impuestos, total, estado, cufe)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $data['numero_factura'],
                $data['id_empresa'],
                $data['id_cliente'],
                $data['id_usuario'],
                $data['fecha_emision'],
                $data['subtotal'],
                $data['impuestos'],
                $data['total'],
                $data['estado'],
                $data['cufe']
            ]);

            $id_factura = $this->pdo->lastInsertId();

            // Insert Detalles
            $stmtDetalle = $this->pdo->prepare("
                INSERT INTO detalle_factura (id_factura, id_producto, cantidad, precio_unitario, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($detalles as $detalle) {
                $stmtDetalle->execute([
                    $id_factura,
                    $detalle['id_producto'],
                    $detalle['cantidad'],
                    $detalle['precio_unitario'],
                    $detalle['subtotal']
                ]);
            }

            // Insert Impuestos
            if (!empty($impuestosData)) {
                $stmtImp = $this->pdo->prepare("
                    INSERT INTO factura_impuesto (id_factura, id_impuesto, valor)
                    VALUES (?, ?, ?)
                ");
                foreach ($impuestosData as $imp) {
                    $stmtImp->execute([
                        $id_factura,
                        $imp['id_impuesto'],
                        $imp['valor']
                    ]);
                }
            }

            $this->pdo->commit();
            return $id_factura; // Return ID instead of bool
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM facturas WHERE id_factura = ?");
        return $stmt->execute([$id]);
    }

    public function getEmpresas()
    {
        return $this->pdo->query("SELECT * FROM empresas ORDER BY razon_social")->fetchAll();
    }

    public function getClientes()
    {
        return $this->pdo->query("SELECT * FROM clientes ORDER BY nombre_cliente")->fetchAll();
    }

    public function getProductos()
    {
        return $this->pdo->query("SELECT * FROM productos ORDER BY nombre_producto")->fetchAll();
    }

    public function getImpuestos()
    {
        return $this->pdo->query("SELECT * FROM impuestos ORDER BY nombre_impuesto")->fetchAll();
    }
}
