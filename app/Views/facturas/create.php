<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Factura | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .producto-item {
            display: grid;
            grid-template-columns: 3fr 1fr 40px;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Crear Nueva Factura</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Registrar una nueva transacción de venta</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/facturas" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver al listado
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div class="section-card" style="max-width: 900px; margin: 0 auto;">

            <?php if (isset($resolucion)): ?>
                <div class="alert"
                    style="background: #e6f7ff; border: 1px solid #91d5ff; color: #0050b3; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-info"></i>
                    <div>
                        <strong>Resolución Activa:</strong> Prefijo: <?= $resolucion['prefijo'] ?> |
                        Consecutivo: <?= $resolucion['consecutivo_actual'] ?> / <?= $resolucion['consecutivo_final'] ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/facturas/guardar" id="invoiceForm">

                <h3 class="section-title"
                    style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                    Información General</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Empresa Emisora</label>
                        <select name="id_empresa" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($empresas as $e): ?>
                                <option value="<?= $e['id_empresa'] ?>"><?= htmlspecialchars($e['razon_social']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Cliente Receptor</label>
                        <select name="id_cliente" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($clientes as $c): ?>
                                <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['nombre_cliente']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Fecha de Emisión</label>
                        <input type="date" name="fecha_emision" value="<?= date('Y-m-d') ?>" readonly
                            style="background-color: #f5f6f8; cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label>Estado Inicial</label>
                        <select name="estado" required>
                            <option value="emitida">Emitida</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="anulada">Anulada</option>
                        </select>
                    </div>
                </div>

                <h3 class="section-title"
                    style="margin-top: 30px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                    Detalle de Productos</h3>

                <div id="productos-container"
                    style="background: #f9f9f9; padding: 15px; border-radius: 8px; border: 1px solid #eee;">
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

                <button type="button" id="agregar-producto" class="btn btn-outline"
                    style="margin-top: 10px; width: 100%;">
                    <i class="fa-solid fa-plus"></i> Agregar otro producto
                </button>

                <h3 class="section-title"
                    style="margin-top: 30px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                    Impuestos Aplicables</h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                    <?php if (!empty($impuestos)): ?>
                        <?php foreach ($impuestos as $imp): ?>
                            <div
                                style="background: #fff; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" name="impuestos[<?= $imp['id_impuesto'] ?>][id_impuesto]"
                                    value="<?= $imp['id_impuesto'] ?>" checked style="width: auto;">
                                <div>
                                    <div style="font-weight: 500; font-size: 0.9rem;">
                                        <?= htmlspecialchars($imp['nombre_impuesto']) ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?= $imp['porcentaje'] ?>%</div>
                                </div>
                                <input type="hidden" name="impuestos[<?= $imp['id_impuesto'] ?>][porcentaje]"
                                    value="<?= $imp['porcentaje'] ?>">
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: var(--text-muted);">No hay impuestos configurados.</p>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 40px; text-align: right; display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" id="btnPreview" class="btn btn-outline"
                        style="padding: 10px 24px; font-size: 1rem; border-color: #2C3E50; color: #2C3E50;">
                        <i class="fa-solid fa-eye"></i> Previsualizar
                    </button>
                    <button type="button" id="btnSave" class="btn btn-primary"
                        style="padding: 10px 24px; font-size: 1rem;">
                        <i class="fa-solid fa-save"></i> Guardar y Emitir
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        let productoIndex = 1;

        // Form Handling
        const form = document.getElementById('invoiceForm');
        const btnPreview = document.getElementById('btnPreview');
        const btnSave = document.getElementById('btnSave');
        const originalAction = form.action;

        btnPreview.addEventListener('click', function () {
            if (form.checkValidity()) {
                form.action = '<?= BASE_URL ?>/facturas/preview';
                form.target = '_blank';
                form.submit();
                // Reset after submission
                setTimeout(() => {
                    form.target = '_self';
                    form.action = originalAction;
                }, 500);
            } else {
                form.reportValidity();
            }
        });

        btnSave.addEventListener('click', function () {
            if (form.checkValidity()) {
                form.action = originalAction;
                form.target = '_self';
                form.submit();
            } else {
                form.reportValidity();
            }
        });

        document.getElementById('agregar-producto').addEventListener('click', function () {
            const container = document.getElementById('productos-container');
            const div = document.createElement('div');
            div.classList.add('producto-item');

            let selectHTML = `<select name="productos[${productoIndex}][id_producto]" class="producto-select" required>`;
            selectHTML += `<option value="">Seleccione Producto</option>`;
            <?php foreach ($productos as $p): ?>
                selectHTML += `<option value="<?= $p['id_producto'] ?>" data-precio="<?= $p['precio'] ?>"><?= htmlspecialchars($p['nombre_producto']) ?> - $<?= number_format($p['precio'], 0, ",", ".") ?></option>`;
            <?php endforeach; ?>
            selectHTML += `</select>`;

            div.innerHTML = selectHTML + `
                <input type="number" name="productos[${productoIndex}][cantidad]" value="1" min="1" placeholder="Cant" required>
                <input type="hidden" name="productos[${productoIndex}][precio_unitario]" value="0" class="precio-hidden">
                <button type="button" class="btn btn-outline" style="color: var(--danger-color); border-color: var(--danger-color); padding: 0;" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-trash"></i>
                </button>
            `;

            container.appendChild(div);
            productoIndex++;
        });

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