<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pago | GP-Factura.Pro</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <!-- HEADER -->
        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Pago</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">
                    Modifica la información del pago registrado
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="/GP-Factura.Pro/pagos" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <!-- CARD -->
        <div style="max-width: 750px; margin: 0 auto;">
            <div class="section-card">

                <form method="post" action="/GP-Factura.Pro/pagos/actualizar?id=<?= $pago['id_pago'] ?>">

                    <div class="form-group">
                        <label>Factura</label>
                        <select name="id_factura" required>
                            <option value="">Seleccionar factura</option>
                            <?php foreach ($facturas as $f): ?>
                                <option value="<?= $f['id_factura'] ?>" <?= $f['id_factura'] == $pago['id_factura'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['numero_factura']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Método de Pago</label>
                        <select name="id_metodo" required>
                            <option value="">Seleccionar método</option>
                            <?php foreach ($metodos as $m): ?>
                                <option value="<?= $m['id_metodo'] ?>" <?= $m['id_metodo'] == $pago['id_metodo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['nombre_metodo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Monto</label>
                        <input type="number" step="0.01" name="monto" value="<?= htmlspecialchars($pago['monto']) ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Fecha de Pago</label>
                        <input type="date" name="fecha_pago"
                            value="<?= htmlspecialchars($pago['fecha_pago'] ? date('Y-m-d', strtotime($pago['fecha_pago'])) : '') ?>"
                            readonly style="background-color: #f5f6f8; cursor: not-allowed;" required>
                    </div>

                    <div class="form-group">
                        <label>Referencia</label>
                        <input type="text" name="referencia" value="<?= htmlspecialchars($pago['referencia'] ?? '') ?>"
                            readonly style="background-color: #e9ecef;">
                    </div>

                    <!-- CAMPOS DINÁMICOS -->
                    <div id="campos-extra">

                        <?php
                        $methodId = (int) ($pago['id_metodo'] ?? 0);

                        if ($methodId === 1) {
                            echo '<div class="form-group"><label>Recibido Por</label>';
                            echo '<input type="text" name="recibido_por" value="' . htmlspecialchars($pago['recibido_por'] ?? '') . '" required></div>';
                        } elseif ($methodId === 2) {
                            echo '<div class="form-group"><label>No. Transacción / Comprobante</label>';
                            echo '<input type="text" name="numero_transaccion" value="' . htmlspecialchars($pago['numero_transaccion'] ?? '') . '" readonly style="background-color: #e9ecef;" required></div>';
                            echo '<div class="form-group"><label>Banco Origen</label>';
                            echo '<input type="text" name="banco_origen" value="' . htmlspecialchars($pago['banco_origen'] ?? '') . '" required></div>';
                            echo '<div class="form-group"><label>Banco Destino</label>';
                            echo '<input type="text" name="banco_destino" value="' . htmlspecialchars($pago['banco_destino'] ?? '') . '" required></div>';
                        } elseif ($methodId === 3) {
                            echo '<div class="form-group"><label>Número de Tarjeta</label>';
                            echo '<input type="text" name="numero_tarjeta" value="' . htmlspecialchars($pago['numero_tarjeta'] ?? '') . '" required></div>';
                            echo '<div class="form-group"><label>Titular</label>';
                            echo '<input type="text" name="titular_tarjeta" value="' . htmlspecialchars($pago['titular_tarjeta'] ?? '') . '" required></div>';
                            echo '<div class="form-group"><label>Fecha Expiración</label>';
                            echo '<input type="month" name="fecha_expiracion" value="' . htmlspecialchars($pago['fecha_expiracion'] ?? '') . '" required></div>';
                            echo '<div class="form-group"><label>CVV</label>';
                            echo '<input type="text" name="cvv" value="' . htmlspecialchars($pago['cvv'] ?? '') . '" required></div>';
                            echo '<div class="form-group"><label>Cuotas</label>';
                            echo '<input type="number" name="cuotas" value="' . htmlspecialchars($pago['cuotas'] ?? '') . '"></div>';
                            echo '<div class="form-group"><label>Banco</label>';
                            echo '<input type="text" name="banco" value="' . htmlspecialchars($pago['banco'] ?? '') . '"></div>';
                        }
                        ?>

                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Pago
                        </button>
                        <a href="/GP-Factura.Pro/pagos" class="btn btn-outline">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        document.querySelector("select[name='id_metodo']").addEventListener("change", function () {
            let v = this.value;
            let box = document.getElementById("campos-extra");
            box.innerHTML = "";

            if (v === "1") {
                box.innerHTML = `
            <div class="form-group">
                <label>Recibido Por</label>
                <input type="text" name="recibido_por" required>
            </div>`;
            }
            if (v === "2") {
                box.innerHTML = `
            <div class="form-group">
                <label>No. Transacción / Comprobante</label>
                <input type="text" name="numero_transaccion" value="<?= $nextTransactionNumber ?>" readonly style="background-color: #e9ecef;" required>
            </div>
            <div class="form-group">
                <label>Banco Origen</label>
                <input type="text" name="banco_origen" required>
            </div>
            <div class="form-group">
                <label>Banco Destino</label>
                <input type="text" name="banco_destino" required>
            </div>`;
            }
            if (v === "3") {
                box.innerHTML = `
            <div class="form-group">
                <label>Número de Tarjeta</label>
                <input type="text" name="numero_tarjeta" required>
            </div>
            <div class="form-group">
                <label>Titular</label>
                <input type="text" name="titular_tarjeta" required>
            </div>
            <div class="form-group">
                <label>Fecha Expiración</label>
                <input type="month" name="fecha_expiracion" required>
            </div>
            <div class="form-group">
                <label>CVV</label>
                <input type="text" name="cvv" required>
            </div>
            <div class="form-group">
                <label>Cuotas</label>
                <input type="number" name="cuotas">
            </div>
            <div class="form-group">
                <label>Banco</label>
                <input type="text" name="banco">
            </div>`;
            }
        });
    </script>

</body>

</html>