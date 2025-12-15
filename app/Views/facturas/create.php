<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Crear Factura | GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .producto-item {
            margin-bottom: 10px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .producto-item select {
            flex: 2;
        }

        .producto-item input {
            width: 100px;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-file-circle-check"></i> Crear Nueva Factura</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container" style="max-width: 800px;">
            <div class="card" style="text-align:left;">
                <h2 style="margin-bottom: 20px;">Registrar Factura Electrónica</h2>

                <?php if (isset($resolucion)): ?>
                    <div style="margin-bottom: 15px; background: #e9ecef; padding: 10px; border-radius: 5px;">
                        <strong>Resolución Activa:</strong> Prefix: <?= $resolucion['prefijo'] ?> |
                        Consecutivo: <?= $resolucion['consecutivo_actual'] ?> / <?= $resolucion['consecutivo_final'] ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="/GP-Factura.Pro/facturas/guardar">
                    <label>Empresa</label>
                    <select name="id_empresa" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($empresas as $e): ?>
                            <option value="<?= $e['id_empresa'] ?>"><?= htmlspecialchars($e['razon_social']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Cliente</label>
                    <select name="id_cliente" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['nombre_cliente']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Fecha de Emisión (Automática)</label>
                    <input type="date" name="fecha_emision" value="<?= date('Y-m-d') ?>" readonly
                        style="background-color: #e9ecef;">

                    <label>Estado</label>
                    <select name="estado" required>
                        <option value="emitida">Emitida</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="anulada">Anulada</option>
                    </select>

                    <h3>Productos</h3>
                    <div id="productos-container">
                        <div class="producto-item">
                            <select name="productos[0][id_producto]" class="producto-select" required>
                                <option value="">Seleccione Producto</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id_producto'] ?>" data-precio="<?= $p['precio'] ?>">
                                        <?= htmlspecialchars($p['nombre_producto']) ?> -
                                        $<?= number_format($p['precio'], 0, ",", ".") ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="productos[0][cantidad]" value="1" min="1" placeholder="Cant"
                                required>
                            <input type="hidden" name="productos[0][precio_unitario]" value="0" class="precio-hidden">
                        </div>
                    </div>
                    <button type="button" id="agregar-producto" class="btn" style="background: #777;">+ Agregar
                        producto</button>

                    <h3>Impuestos</h3>
                    <?php if (!empty($impuestos)): ?>
                        <?php foreach ($impuestos as $imp): ?>
                            <div style="margin-bottom: 5px;">
                                <input type="checkbox" name="impuestos[<?= $imp['id_impuesto'] ?>][id_impuesto]"
                                    value="<?= $imp['id_impuesto'] ?>" checked>
                                <?= htmlspecialchars($imp['nombre_impuesto']) ?> (<?= $imp['porcentaje'] ?>%)
                                <input type="hidden" name="impuestos[<?= $imp['id_impuesto'] ?>][porcentaje]"
                                    value="<?= $imp['porcentaje'] ?>">
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No hay impuestos configurados.</p>
                    <?php endif; ?>

                    <button class="btn create" type="submit" style="margin-top: 20px;">Guardar Factura</button>
                </form>

                <br>
                <a href="/GP-Factura.Pro/facturas" class="btn"
                    style="background:#6c757d; width:100%; text-align:center;">
                    ← Volver al listado
                </a>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>

    <script>
        let productoIndex = 1;

        document.getElementById('agregar-producto').addEventListener('click', function () {
            const container = document.getElementById('productos-container');
            const div = document.createElement('div');
            div.classList.add('producto-item');

            let selectHTML =
                `<select name="productos[${productoIndex}][id_producto]" class="producto-select" required>`;
            selectHTML += `<option value="">Seleccione Producto</option>`;
            <?php foreach ($productos as $p): ?>
                selectHTML +=
                    `<option value="<?= $p['id_producto'] ?>" data-precio="<?= $p['precio'] ?>"><?= htmlspecialchars($p['nombre_producto']) ?> - $<?= number_format($p['precio'], 0, ",", ".") ?></option>`;
            <?php endforeach; ?>
            selectHTML += `</select>`;

            // Crear el bloque del producto
            div.innerHTML = selectHTML + `
            <input type="number" name="productos[${productoIndex}][cantidad]" value="1" min="1" placeholder="Cant" required>
            <input type="hidden" name="productos[${productoIndex}][precio_unitario]" value="0" class="precio-hidden">
            <button type="button" class="btn btn-danger" style="padding: 5px 10px;" onclick="this.parentElement.remove()">X</button>
        `;

            container.appendChild(div);
            productoIndex++;
        });

        // 🔥 ACTUALIZAR PRECIO AUTOMÁTICAMENTE AL CAMBIAR PRODUCTO
        document.addEventListener("change", function (e) {
            if (e.target.classList.contains("producto-select")) {
                const item = e.target.closest(".producto-item");
                const hidden = item.querySelector(".precio-hidden");
                const selectedOption = e.target.selectedOptions[0];
                if (selectedOption.dataset.precio) {
                    hidden.value = selectedOption.dataset.precio;
                } else {
                    hidden.value = 0;
                }
            }
        });
    </script>
</body>

</html>