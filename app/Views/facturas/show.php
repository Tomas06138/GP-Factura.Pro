<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Ver Factura | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-file-invoice"></i> Detalle de Factura
                #<?= htmlspecialchars($factura['numero_factura'] ?? 'N/A') ?></h1>
            <div style="height: 40px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <h3>Información General</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 10px; font-weight: bold; width: 200px;">Número de Factura:</td>
                        <td style="padding: 10px;"><?= htmlspecialchars($factura['numero_factura'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;">Fecha de Emisión:</td>
                        <td style="padding: 10px;"><?= htmlspecialchars($factura['fecha_emision'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;">Fecha de Vencimiento:</td>
                        <td style="padding: 10px;"><?= htmlspecialchars($factura['fecha_vencimiento'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;">Estado:</td>
                        <td style="padding: 10px;"><?= htmlspecialchars($factura['estado'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;">Total:</td>
                        <td style="padding: 10px; font-size: 1.2rem; color: var(--primary-color); font-weight: bold;">
                            $<?= number_format($factura['total'] ?? 0, 2) ?>
                        </td>
                    </tr>
                </table>
            </div>

            <?php if (!empty($factura['detalles'])): ?>
                <div class="card">
                    <h3>Productos</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($factura['detalles'] as $detalle): ?>
                                <tr>
                                    <td><?= htmlspecialchars($detalle['nombre_producto'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($detalle['cantidad'] ?? 0) ?></td>
                                    <td>$<?= number_format($detalle['precio_unitario'] ?? 0, 2) ?></td>
                                    <td>$<?= number_format($detalle['subtotal'] ?? 0, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div style="margin-top: 20px;">
                <a href="<?= BASE_URL ?>/facturas" class="btn">
                    <i class="fa-solid fa-arrow-left"></i> Volver al Listado
                </a>
                <a href="<?= BASE_URL ?>/facturas/imprimir?id=<?= $factura['id_factura'] ?>" class="btn"
                    style="background-color: #10b981;">
                    <i class="fa-solid fa-print"></i> Imprimir
                </a>
            </div>
        </div>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica
        </footer>
    </div>
</body>

</html>