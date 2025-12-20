<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Pago | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Registrar Pago</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Asocia un recaudo a una factura existente</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/pagos" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/pagos/guardar">

                    <h3 class="section-title"><i class="fa-solid fa-file-invoice-dollar"></i> Datos del Pago</h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Seleccionar Factura</label>
                            <select name="id_factura" required>
                                <option value="">-- Seleccionar factura --</option>
                                <?php foreach ($facturas as $f): ?>
                                    <option value="<?= $f['id_factura'] ?>" <?= (isset($selected_factura_id) && $selected_factura_id == $f['id_factura']) ? 'selected' : '' ?>>
                                        Factura #<?= htmlspecialchars($f['numero_factura']) ?> -
                                        <?= htmlspecialchars($f['nombre_cliente'] ?? 'Sin Cliente') ?>
                                        ($<?= number_format($f['total'] ?? 0, 0, ',', '.') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Método de Pago</label>
                            <select name="id_metodo" required>
                                <option value="">-- Seleccionar método --</option>
                                <?php foreach ($metodos as $m): ?>
                                    <option value="<?= $m['id_metodo'] ?>"><?= htmlspecialchars($m['nombre_metodo']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Monto a Pagar</label>
                            <input type="number" step="0.01" name="monto" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>Fecha del Pago</label>
                            <input type="date" name="fecha_pago" value="<?= date('Y-m-d') ?>" readonly
                                style="background-color: #f5f6f8; cursor: not-allowed;" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Referencia (Automática)</label>
                        <input name="referencia" value="<?= $nextReference ?>" readonly
                            style="background-color: #f5f6f8; color: var(--text-muted);">
                    </div>

                    <!-- Campos dinámicos según método -->
                    <div id="campos-extra"
                        style="background: #f9fafb; padding: 20px; border-radius: 8px; border: 1px solid #e3e6ea; margin-bottom: 20px; display: none;">
                    </div>

                    <?php if (isset($id_resolucion)): ?>
                        <input type="hidden" name="id_resolucion" value="<?= $id_resolucion ?>">
                    <?php endif; ?>

                    <div style="text-align: right; margin-top: 20px;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Guardar Pago
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        const nextTransactionNumber = "<?= $nextTransactionNumber ?>";
        const box = document.getElementById("campos-extra");

        document.querySelector("select[name='id_metodo']").addEventListener("change", function () {
            let v = this.value;
            box.innerHTML = "";
            box.style.display = "none";

            if (v) {
                box.style.display = "grid";
                box.style.gridTemplateColumns = "1fr 1fr";
                box.style.gap = "15px";
            }

            if (v === "1") { // Efectivo
                box.innerHTML = `
                <div class="form-group" style="grid-column: span 2;">
                    <label>Recibido Por</label>
                    <input type="text" name="recibido_por" placeholder="Nombre de quien recibe el dinero" required>
                </div>
            `;
            } else if (v === "2") { // Transferencia
                box.innerHTML = `
                <div class="form-group">
                    <label>No. Transacción (Automático)</label>
                    <input type="text" name="numero_transaccion" value="${nextTransactionNumber}" readonly style="background-color: #e9ecef;">
                </div>
                <div class="form-group">
                    <label>Banco Origen</label>
                    <input type="text" name="banco_origen" placeholder="Banco del cliente" required>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Banco Destino</label>
                    <input type="text" name="banco_destino" placeholder="Cuenta destino en nuestra empresa" required>
                </div>
            `;
            } else if (v === "3") { // Tarjeta
                box.innerHTML = `
                <div class="form-group">
                    <label>Número de Tarjeta (Últimos 4)</label>
                    <input type="text" maxlength="16" name="numero_tarjeta" placeholder="xxxx-xxxx-xxxx-1234" required>
                </div>
                <div class="form-group">
                    <label>Titular de la Tarjeta</label>
                    <input type="text" name="titular_tarjeta" placeholder="Nombre en la tarjeta" required>
                </div>
                <div class="form-group">
                    <label>Fecha Expiración</label>
                    <input type="month" name="fecha_expiracion" required>
                </div>
                <div class="form-group">
                    <label>CVV</label>
                    <input type="text" maxlength="4" name="cvv" placeholder="***" required>
                </div>
                <div class="form-group">
                    <label>Cuotas</label>
                    <input type="number" name="cuotas" value="1" min="1">
                </div>
                <div class="form-group">
                    <label>Banco Emisor</label>
                    <input type="text" name="banco" placeholder="Ej. Davivienda">
                </div>
            `;
            } else if (v !== "") { // Otros
                box.innerHTML = `
                <div class="form-group" style="grid-column: span 2;">
                    <label>Detalles / Observaciones</label>
                    <textarea name="recibido_por" placeholder="Ingrese detalles adicionales del pago..." style="width:100%; padding:10px; border-radius:6px; border:1px solid #d1d5db; font-family: inherit;" rows="3" required></textarea>
                </div>
                `;
            }
        });
    </script>
</body>

</html>