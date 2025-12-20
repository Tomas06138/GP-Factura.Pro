<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Ver Factura | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Detalle de Factura #<?= htmlspecialchars($factura['numero_factura'] ?? 'N/A') ?>
                </h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Visualización detallada del documento</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="<?= BASE_URL ?>/facturas/imprimir?id=<?= $factura['id_factura'] ?>" class="btn btn-outline"
                    style="border-color: #10b981; color: #10b981;">
                    <i class="fa-solid fa-print"></i> Imprimir
                </a>
                <a href="<?= BASE_URL ?>/facturas" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr; gap: 20px;">

            <div class="section-card">
                <h3 class="section-title"
                    style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                    Información General
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Número
                        </div>
                        <div style="font-weight: 600; font-size: 1.1rem;">
                            <?= htmlspecialchars($factura['numero_factura'] ?? '-') ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Estado
                        </div>
                        <div>
                            <?php if (($factura['estado'] ?? '') === 'pagada'): ?>
                                <span class="badge badge-success">Pagada</span>
                            <?php elseif (($factura['estado'] ?? '') === 'pendiente'): ?>
                                <span class="badge badge-warning">Pendiente</span>
                            <?php else: ?>
                                <span class="badge"><?= htmlspecialchars($factura['estado'] ?? '-') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Emisión
                        </div>
                        <div style="font-weight: 500;"><?= htmlspecialchars($factura['fecha_emision'] ?? '-') ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Vencimiento
                        </div>
                        <div style="font-weight: 500;"><?= htmlspecialchars($factura['fecha_vencimiento'] ?? '-') ?>
                        </div>
                    </div>
                </div>

                <div
                    style="margin-top: 30px; padding: 15px; background: #f0fdf4; border-radius: 8px; border: 1px solid #bbf7d0; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600; color: #166534;">Total Facturado</span>
                    <span
                        style="font-size: 1.5rem; font-weight: 700; color: #166534;">$<?= number_format($factura['total'] ?? 0, 0, ',', '.') ?></span>
                </div>
            </div>

            <?php if (!empty($factura['detalles'])): ?>
                <div class="section-card">
                    <h3 class="section-title"
                        style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                        Detalle de Productos
                    </h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th style="text-align: center;">Cant.</th>
                                    <th style="text-align: right;">Precio Unit.</th>
                                    <th style="text-align: right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($factura['detalles'] as $detalle): ?>
                                    <tr>
                                        <td style="font-weight: 500;">
                                            <?= htmlspecialchars($detalle['nombre_producto'] ?? '-') ?>
                                        </td>
                                        <td style="text-align: center;"><?= htmlspecialchars($detalle['cantidad'] ?? 0) ?></td>
                                        <td style="text-align: right;">
                                            $<?= number_format($detalle['precio_unitario'] ?? 0, 0, ',', '.') ?></td>
                                        <td style="text-align: right; font-weight: 600;">
                                            $<?= number_format($detalle['subtotal'] ?? 0, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>

</html>