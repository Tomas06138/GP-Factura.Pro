<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Factura | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-file-pen"></i> Editar Factura
                #<?= htmlspecialchars($factura['numero_factura'] ?? 'N/A') ?></h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container" style="max-width: 900px;">
            <div class="card" style="text-align:left;">
                <form method="post" action="<?= BASE_URL ?>/facturas/actualizar">
                    <input type="hidden" name="id_factura" value="<?= $factura['id_factura'] ?>">

                    <h3>Información General</h3>

                    <label>Empresa</label>
                    <select name="id_empresa">
                        <option value="">-- Ninguna --</option>
                        <?php foreach ($empresas as $e): ?>
                            <option value="<?= $e['id_empresa'] ?>" <?= $factura['id_empresa'] == $e['id_empresa'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['razon_social']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Cliente</label>
                    <select name="id_cliente">
                        <option value="">-- Ninguno --</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id_cliente'] ?>" <?= $factura['id_cliente'] == $c['id_cliente'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nombre_cliente']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Número de Factura</label>
                    <input type="text" name="numero_factura"
                        value="<?= htmlspecialchars($factura['numero_factura']) ?>" required>

                    <label>Fecha de Emisión</label>
                    <input type="date" name="fecha_emision"
                        value="<?= $factura['fecha_emision'] ? date('Y-m-d', strtotime($factura['fecha_emision'])) : '' ?>">

                    <div style="display: flex; gap: 20px;">
                        <div style="flex: 1;">
                            <label>Subtotal</label>
                            <input type="number" step="0.01" name="subtotal"
                                value="<?= htmlspecialchars($factura['subtotal']) ?>">
                        </div>
                        <div style="flex: 1;">
                            <label>Impuestos</label>
                            <input type="number" step="0.01" name="impuestos"
                                value="<?= htmlspecialchars($factura['impuestos']) ?>">
                        </div>
                    </div>

                    <label>Total</label>
                    <input type="number" step="0.01" name="total"
                        value="<?= htmlspecialchars($factura['total']) ?>" required>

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

                    <h3 style="margin-top: 30px;">Productos</h3>

                    <?php if (!empty($factura['detalles'])): ?>
                        <table class="table" style="width: 100%; margin-top: 10px;">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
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
                                                value="<?= $d['cantidad'] ?>" required style="width: 80px;">
                                        </td>
                                        <td>
                                            <input type="number" name="precio[<?= $d['id_detalle'] ?>]" step="0.01"
                                                value="<?= $d['precio_unitario'] ?>" required style="width: 120px;">
                                        </td>
                                        <td>
                                            $<?= number_format($d['subtotal'], 2) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="text-align: center; color: #666;">No hay productos en esta factura.</p>
                    <?php endif; ?>

                    <div style="margin-top: 30px; display: flex; gap: 10px;">
                        <button class="btn" type="submit" style="background-color: #777; color: white;">
                            <i class="fa-solid fa-save"></i> Guardar Cambios
                        </button>
                        <a href="<?= BASE_URL ?>/facturas" class="btn"
                            style="background-color: #6c757d; color: white; text-decoration: none;">
                            <i class="fa-solid fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>