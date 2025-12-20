<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Estadísticas</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2657fb;
        }

        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }

        .kpi-container {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .kpi-box {
            display: table-cell;
            width: 33%;
            text-align: center;
            padding: 10px;
            border: 1px solid #eee;
            background: #f9f9f9;
        }

        .kpi-title {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }

        .kpi-value {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 5px 0;
        }

        .section-title {
            font-size: 18px;
            border-bottom: 2px solid #2657fb;
            padding-bottom: 5px;
            margin-bottom: 15px;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #444;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #aaa;
            padding: 10px;
            border-top: 1px solid #eee;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>GP-Factura.Pro</h1>
        <p>Reporte de Estadísticas Financieras</p>
        <p>Generado el: <?= date('d/m/Y H:i A') ?></p>
    </div>

    <!-- KPIs -->
    <div class="kpi-container">
        <div class="kpi-box">
            <div class="kpi-title">Ingresos Totales</div>
            <div class="kpi-value">$<?= number_format($total_general, 0, ',', '.') ?></div>
        </div>
        <div class="kpi-box">
            <div class="kpi-title">Transacciones</div>
            <div class="kpi-value"><?= number_format($count_general) ?></div>
        </div>
        <div class="kpi-box">
            <div class="kpi-title">Ticket Promedio</div>
            <?php $ticket = $count_general > 0 ? $total_general / $count_general : 0; ?>
            <div class="kpi-value">$<?= number_format($ticket, 0, ',', '.') ?></div>
        </div>
    </div>

    <!-- Monthly Stats -->
    <h3 class="section-title">Histórico Mensual (Últimos 12 Meses)</h3>
    <table>
        <thead>
            <tr>
                <th>Mes</th>
                <th class="text-right">Facturas</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Impuestos</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $meses = [1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'];
            foreach ($monthly_stats as $stat):
                ?>
                <tr>
                    <td><?= $meses[$stat['mes']] ?>     <?= $stat['anio'] ?></td>
                    <td class="text-right"><?= $stat['total_facturas'] ?></td>
                    <td class="text-right">$<?= number_format($stat['subtotal_sin_impuestos'], 0, ',', '.') ?></td>
                    <td class="text-right">$<?= number_format($stat['total_impuestos'], 0, ',', '.') ?></td>
                    <td class="text-right"><strong>$<?= number_format($stat['total_ventas'], 0, ',', '.') ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Payment Methods -->
    <h3 class="section-title">Desglose por Método de Pago</h3>
    <table>
        <thead>
            <tr>
                <th>Método</th>
                <th class="text-right">Transacciones</th>
                <th class="text-right">Monto Total</th>
                <th class="text-right">Participación</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats as $stat):
                $porcentaje = ($total_general > 0) ? ($stat['total_monto'] / $total_general) * 100 : 0;
                ?>
                <tr>
                    <td><?= htmlspecialchars($stat['nombre_metodo']) ?></td>
                    <td class="text-right"><?= $stat['total_pagos'] ?></td>
                    <td class="text-right">$<?= number_format($stat['total_monto'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($porcentaje, 1) ?>%</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Este documento es un reporte generado automáticamente por el sistema GP-Factura.Pro.
    </div>
</body>

</html>