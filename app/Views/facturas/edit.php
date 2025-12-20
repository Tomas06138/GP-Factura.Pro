<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Factura | GP-Factura.Pro</title>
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
                <h1 class="page-title">Editar Factura #<?= htmlspecialchars($factura['numero_factura'] ?? 'N/A') ?></h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Modifica los detalles del documento</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/facturas" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 1000px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/facturas/actualizar">
                    <input type="hidden" name="id_factura" value="<?= $factura['id_factura'] ?>">

                    <h3 class="section-title"
                        style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                        Información General
                    </h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Empresa</label>
                            <select name="id_empresa">
                                <option value="">-- Ninguna --</option>
                                <?php foreach ($empresas as $e): ?>
                                    <option value="<?= $e['id_empresa'] ?>" <?= $factura['id_empresa'] == $e['id_empresa'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($e['razon_social']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Cliente</label>
                            <select name="id_cliente">
                                <option value="">-- Ninguno --</option>
                                <?php foreach ($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>" <?= $factura['id_cliente'] == $c['id_cliente'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['nombre_cliente']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Número de Factura</label>
                            <input type="text" name="numero_factura"
                                value="<?= htmlspecialchars($factura['numero_factura']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Fecha de Emisión</label>
                            <input type="date" name="fecha_emision"
                                value="<?= $factura['fecha_emision'] ? date('Y-m-d', strtotime($factura['fecha_emision'])) : '' ?>"
                                readonly style="background-color: #f5f6f8; cursor: not-allowed;">
                        </div>

                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado">
                                <option value="emitida" <?= $factura['estado'] == 'emitida' ? 'selected' : '' ?>>Emitida
                                </option>
                                <option value="pagada" <?= $factura['estado'] == 'pagada' ? 'selected' : '' ?>>Pagada
                                </option>
                                <option value="anulada" <?= $factura['estado'] == 'anulada' ? 'selected' : '' ?>>Anulada
                                </option>
                                <option value="pendiente" <?= $factura['estado'] == 'pendiente' ? 'selected' : '' ?>>
                                    Pendiente</option>
                            </select>
                        </div>
                    </div>

                    <h3 class="section-title"
                        style="margin-top: 30px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                        Productos en la Factura
                    </h3>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th style="width: 120px;">Cantidad</th>
                                    <th style="width: 150px;">Precio Unit.</th>
                                    <th style="width: 150px; text-align: right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($factura['detalles'])): ?>
                                    <?php foreach ($factura['detalles'] as $d): ?>
                                        <tr>
                                            <td>
                                                <select name="producto[<?= $d['id_detalle'] ?>]" style="width: 100%;">
                                                    <?php foreach ($productos as $p): ?>
                                                        <option value="<?= $p['id_producto'] ?>"
                                                            <?= $d['id_producto'] == $p['id_producto'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($p['nombre_producto']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="cantidad[<?= $d['id_detalle'] ?>]" step="1"
                                                    value="<?= $d['cantidad'] ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" name="precio[<?= $d['id_detalle'] ?>]" step="0.01"
                                                    value="<?= $d['precio_unitario'] ?>" required>
                                            </td>
                                            <td style="text-align: right; font-weight: 500;">
                                                $<?= number_format($d['subtotal'], 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay productos en esta factura
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div
                        style="margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 8px; border: 1px solid var(--border-color);">
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>Subtotal Base</label>
                                <input type="number" step="0.01" name="subtotal"
                                    value="<?= htmlspecialchars($factura['subtotal']) ?>">
                            </div>
                            <div class="form-group">
                                <label>Impuestos Totales</label>
                                <input type="number" step="0.01" name="impuestos"
                                    value="<?= htmlspecialchars($factura['impuestos']) ?>">
                            </div>
                            <div class="form-group">
                                <label>Total Compra</label>
                                <input type="number" step="0.01" name="total"
                                    value="<?= htmlspecialchars($factura['total']) ?>" required
                                    style="font-weight: 600; color: var(--primary-color);">
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 30px; text-align: right;">
                        <button class="btn btn-primary" type="submit" style="padding: 10px 24px;">
                            <i class="fa-solid fa-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>

</html>