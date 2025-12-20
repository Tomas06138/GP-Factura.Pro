<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class EstadisticaMensual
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

    /**
     * Get all monthly statistics ordered by year and month descending
     */
    public function getAll()
    {
        $sql = "
            SELECT * FROM estadisticas_mensuales 
            ORDER BY anio DESC, mes DESC
        ";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get statistics for a specific month and year
     */
    public function getByMonthYear($mes, $anio)
    {
        $sql = "
            SELECT * FROM estadisticas_mensuales 
            WHERE mes = ? AND anio = ?
        ";
        return $this->query($sql, [$mes, $anio])->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Check if statistics exist for a specific month and year
     */
    public function exists($mes, $anio)
    {
        $sql = "
            SELECT COUNT(*) FROM estadisticas_mensuales 
            WHERE mes = ? AND anio = ?
        ";
        return $this->query($sql, [$mes, $anio])->fetchColumn() > 0;
    }

    /**
     * Create monthly statistics record
     */
    public function create($data)
    {
        $sql = "
            INSERT INTO estadisticas_mensuales 
            (mes, anio, total_ventas, subtotal_sin_impuestos, total_impuestos, total_facturas, fecha_cierre)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";

        $this->query($sql, [
            $data['mes'],
            $data['anio'],
            $data['total_ventas'],
            $data['subtotal_sin_impuestos'],
            $data['total_impuestos'],
            $data['total_facturas'],
            $data['fecha_cierre']
        ]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Get the last 12 months of statistics
     */
    public function getLast12Months()
    {
        $sql = "
            SELECT * FROM estadisticas_mensuales 
            ORDER BY anio DESC, mes DESC
            LIMIT 12
        ";
        return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Sync statistics from facturas table
     */
    public function syncFromFacturas()
    {
        // Calculate stats from facturas grouping by month and year
        $sql = "
            SELECT 
                MONTH(fecha_emision) as mes,
                YEAR(fecha_emision) as anio,
                COUNT(*) as total_facturas,
                SUM(total) as total_ventas,
                SUM(subtotal) as subtotal_sin_impuestos,
                SUM(impuestos) as total_impuestos
            FROM facturas
            WHERE estado = 'pagada' OR estado = 'emitida' -- Adjust status as needed
            GROUP BY YEAR(fecha_emision), MONTH(fecha_emision)
            ORDER BY anio DESC, mes DESC
        ";

        $stats = $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        // Clear existing current month/year to avoid duplicates or assume upsert
        // For simplicity, we'll try to update if exists, or insert if not.

        foreach ($stats as $stat) {
            if ($this->exists($stat['mes'], $stat['anio'])) {
                // Update
                $updateSql = "
                    UPDATE estadisticas_mensuales 
                    SET total_ventas = ?, subtotal_sin_impuestos = ?, total_impuestos = ?, total_facturas = ?, fecha_cierre = NOW()
                    WHERE mes = ? AND anio = ?
                ";
                $this->query($updateSql, [
                    $stat['total_ventas'],
                    $stat['subtotal_sin_impuestos'],
                    $stat['total_impuestos'],
                    $stat['total_facturas'],
                    $stat['mes'],
                    $stat['anio']
                ]);
            } else {
                // Insert
                $this->create([
                    'mes' => $stat['mes'],
                    'anio' => $stat['anio'],
                    'total_ventas' => $stat['total_ventas'],
                    'subtotal_sin_impuestos' => $stat['subtotal_sin_impuestos'],
                    'total_impuestos' => $stat['total_impuestos'],
                    'total_facturas' => $stat['total_facturas'],
                    'fecha_cierre' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }
}
