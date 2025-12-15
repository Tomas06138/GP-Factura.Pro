<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Registrar Pago | GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-bag-shopping"></i> Registrar Pago</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="/GP-Factura.Pro/pagos/guardar">

                    <label>Factura</label>
                    <select name="id_factura" required>
                        <option value="">Seleccionar factura</option>
                        <?php foreach ($facturas as $f): ?>
                            <option value="<?= $f['id_factura'] ?>" <?= (isset($selected_factura_id) && $selected_factura_id == $f['id_factura']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f['numero_factura']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Método de Pago</label>
                    <select name="id_metodo" required>
                        <option value="">Seleccionar método</option>
                        <?php foreach ($metodos as $m): ?>
                            <option value="<?= $m['id_metodo'] ?>"><?= htmlspecialchars($m['nombre_metodo']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Monto</label>
                    <input type="number" step="0.01" name="monto" required>

                    <label>Fecha Pago</label>
                    <input type="date" name="fecha_pago" value="<?= date('Y-m-d') ?>" required>

                    <label>Referencia (Automática)</label>
                    <input name="referencia" value="<?= $nextReference ?>" readonly style="background-color: #e9ecef;">

                    <div id="campos-extra"></div>

                    <?php if (isset($id_resolucion)): ?>
                        <input type="hidden" name="id_resolucion" value="<?= $id_resolucion ?>">
                    <?php endif; ?>

                    <button class="btn" type="submit">Guardar</button>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>

    <script>
        const nextTransactionNumber = "<?= $nextTransactionNumber ?>";

        document.querySelector("select[name='id_metodo']").addEventListener("change", function () {
            let v = this.value;
            let box = document.getElementById("campos-extra");
            box.innerHTML = "";

            if (v === "1") { // Efectivo
                box.innerHTML = `
                <label>Recibido Por</label>
                <input type="text" name="recibido_por" placeholder="Nombre de quien recibe" required>
            `;
            } else if (v === "2") { // Transferencia
                box.innerHTML = `
                <label>No. Transacción / Comprobante (Automático)</label>
                <input type="text" name="numero_transaccion" value="${nextTransactionNumber}" readonly style="background-color: #e9ecef;">
                <label>Banco Origen</label>
                <input type="text" name="banco_origen" placeholder="Banco origen" required>
                <label>Banco Destino</label>
                <input type="text" name="banco_destino" placeholder="Banco destino" required>
            `;
            } else if (v === "3") { // Tarjeta
                box.innerHTML = `
                <label>Número de Tarjeta</label>
                <input type="text" maxlength="16" name="numero_tarjeta" placeholder="Número de tarjeta" required>
                <label>Titular</label>
                <input type="text" name="titular_tarjeta" placeholder="Titular" required>
                <label>Fecha Expiración</label>
                <input type="month" name="fecha_expiracion" required>
                <label>CVV</label>
                <input type="text" maxlength="4" name="cvv" placeholder="CVV" required>
                <label>Cuotas</label>
                <input type="number" name="cuotas" placeholder="Cuotas" min="1">
                <label>Banco</label>
                <input type="text" name="banco" placeholder="Banco">
            `;
            } else if (v !== "") { // Otros Métodos (Nequi, DaviPlata, etc.)
                box.innerHTML = `
                <label>Detalles / Observaciones</label>
                <textarea name="recibido_por" placeholder="Ingrese detalles adicionales del pago (banco, transacción, etc.)" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ccc;" rows="3" required></textarea>
                `;
            }
        });
    </script>
</body>

</html>