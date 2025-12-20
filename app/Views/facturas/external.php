<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura de Venta</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .invoice-container {
            max-width: 480px;
            /* Mobile width focus */
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #2C3E50;
            margin: 0;
        }

        .company-details {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .invoice-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0;
            color: #4CAF50;
            text-transform: uppercase;
        }

        .section {
            margin-bottom: 15px;
            font-size: 13px;
        }

        .section-label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 2px;
        }

        .item-list {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 10px;
        }

        .item-list th {
            text-align: left;
            border-bottom: 1px solid #ddd;
            padding: 5px 0;
            color: #888;
            font-size: 11px;
        }

        .item-list td {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            margin-top: 20px;
            border-top: 2px dashed #eee;
            padding-top: 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .total-big {
            font-size: 18px;
            font-weight: bold;
            color: #4CAF50;
            margin-top: 5px;
        }

        .resolution-box {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            padding: 10px;
            border-radius: 4px;
            font-size: 10px;
            color: #777;
            text-align: center;
            margin-top: 20px;
            line-height: 1.4;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            background: #e8f5e9;
            color: #2e7d32;
        }

        .btn-download {
            display: block;
            width: 100%;
            text-align: center;
            background: #2C3E50;
            color: white;
            padding: 12px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="invoice-container">
        <div class="header">
            <h1 class="company-name"><?= $empresa['razon_social'] ?></h1>
            <div class="company-details">
                NIT: <?= $empresa['nit'] ?><br>
                <?= $empresa['direccion'] ?><br>
                Tel: <?= $empresa['telefono'] ?>
            </div>
        </div>

        <div class="invoice-title">
            FACTURA DE VENTA N° <?= $factura['numero_factura'] ?>
            <br>
            <span class="status-badge">DOCUMENTO VÁLIDO</span>
        </div>

        <div class="section">
            <div class="section-label">Cliente:</div>
            <div><?= $cliente['nombre_cliente'] ?></div>
            <div style="font-size:12px; color:#888;">ID: <?= $cliente['numero_doc'] ?></div>
        </div>

        <div class="section">
            <div class="section-label">Fecha de Emisión:</div>
            <div><?= $factura['fecha_emision'] ?></div>
        </div>

        <table class="item-list">
            <thead>
                <tr>
                    <th width="50%">Producto</th>
                    <th width="20%" class="text-right">Cant</th>
                    <th width="30%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <?= $item['nombre_producto'] ?>
                            <div style="font-size:10px; color:#999;"><?= $item['codigo_producto'] ?></div>
                        </td>
                        <td class="text-right"><?= $item['cantidad'] ?></td>
                        <td class="text-right">$<?= number_format($item['subtotal'], 0) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span>Subtotal</span>
                <span>$<?= number_format($factura['subtotal'], 2) ?></span>
            </div>
            <div class="total-row">
                <span>Impuestos</span>
                <span>$<?= number_format($factura['impuestos'], 2) ?></span>
            </div>
            <div class="total-row total-big">
                <span>TOTAL A PAGAR</span>
                <span>$<?= number_format($factura['total'], 2) ?></span>
            </div>
        </div>

        <div class="resolution-box">
            <strong>Resolución de Facturación DIAN</strong><br>
            No. <?= $resolucion['numero_resolucion'] ?> del <?= $resolucion['fecha_resolucion'] ?><br>
            Autoriza del <?= $resolucion['prefijo'] ?><?= $resolucion['consecutivo_inicial'] ?> al
            <?= $resolucion['prefijo'] ?><?= $resolucion['consecutivo_final'] ?><br>
            Esta factura se asimila en todos sus efectos a una letra de cambio. Art 774 del código de comercio.
        </div>

        <div
            style="text-align: center; margin-top: 25px; padding: 15px; background-color: #f0f7ff; border-radius: 8px; border: 1px solid #cce5ff;">
            <div style="font-weight: bold; color: #0056b3; margin-bottom: 5px;">¿Preguntas, Quejas o Reclamos?</div>
            <div style="font-size: 13px; color: #555;">
                Escríbenos a: <a href="mailto:gpfacturapro@gmail.com"
                    style="color: #0056b3; text-decoration: none; font-weight: bold;">gpfacturapro@gmail.com</a>
            </div>
        </div>

        <div style="text-align: center; margin-top: 20px; font-size: 11px; color: #aaa;">
            Generado por GP-Factura.Pro
        </div>

    </div>

</body>

</html>