<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Pago | GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-bag-shopping"></i> Editar Pago</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="/GP-Factura.Pro/pagos/actualizar?id=<?= $pago['id_pago'] ?>">

                    <label>Factura</label>
                    <select name="id_factura" required>
                        <option value="">Seleccionar factura</option>
                        <?php foreach ($facturas as $f): ?>
                            <option value="<?= $f['id_factura'] ?>" <?= $f['id_factura'] == $pago['id_factura'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f['numero_factura']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Método de Pago</label>
                    <select name="id_metodo" required>
                        <option value="">Seleccionar método</option>
                        <?php foreach ($metodos as $m): ?>
                            <option value="<?= $m['id_metodo'] ?>" <?= $m['id_metodo'] == $pago['id_metodo'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['nombre_metodo']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Monto</label>
                    <input type="number" step="0.01" name="monto" value="<?= htmlspecialchars($pago['monto']) ?>"
                        required>

                    <label>Fecha Pago</label>
                    <input type="date" name="fecha_pago"
                        value="<?= htmlspecialchars($pago['fecha_pago'] ? date('Y-m-d', strtotime($pago['fecha_pago'])) : '') ?>"
                        required>

                    <label>Referencia</label>
                    <input name="referencia" value="<?= htmlspecialchars($pago['referencia'] ?? '') ?>" readonly
                        style="background-color: #e9ecef;">

                    <div id="campos-extra">
                        <?php
                        $methodId = (int) ($pago['id_metodo'] ?? 0);
                        if ($methodId === 1) { // Efectivo
                            echo '<label>Recibido Por</label>';
                            echo '<input type="text" name="recibido_por" value="' . htmlspecialchars($pago['recibido_por'] ?? '') . '" required>';
                        } elseif ($methodId === 2) { // Transferencia
                            echo '<label>No. Transacción / Comprobante</label>';
                            echo '<input type="text" name="numero_transaccion" value="' . htmlspecialchars($pago['numero_transaccion'] ?? '') . '" required>';
                            echo '<label>Banco Origen</label>';
                            echo '<input type="text" name="banco_origen" value="' . htmlspecialchars($pago['banco_origen'] ?? '') . '" required>';
                            echo '<label>Banco Destino</label>';
                            echo '<input type="text" name="banco_destino" value="' . htmlspecialchars($pago['banco_destino'] ?? '') . '" required>';
                        } elseif ($methodId === 3) { // Tarjeta
                            echo '<label>Número de Tarjeta</label>';
                            echo '<input type="text" name="numero_tarjeta" value="' . htmlspecialchars($pago['numero_tarjeta'] ?? '') . '" required>';
                            echo '<label>Titular</label>';
                            echo '<input type="text" name="titular_tarjeta" value="' . htmlspecialchars($pago['titular_tarjeta'] ?? '') . '" required>';
                            echo '<label>Fecha Expiración</label>';
                            echo '<input type="month" name="fecha_expiracion" value="' . htmlspecialchars($pago['fecha_expiracion'] ?? '') . '" required>';
                            echo '<label>CVV</label>';
                            echo '<input type="text" name="cvv" value="' . htmlspecialchars($pago['cvv'] ?? '') . '" required>';
                            echo '<label>Cuotas</label>';
                            echo '<input type="number" name="cuotas" value="' . htmlspecialchars($pago['cuotas'] ?? '') . '">';
                            echo '<label>Banco</label>';
                            echo '<input type="text" name="banco" value="' . htmlspecialchars($pago['banco'] ?? '') . '">';
                        }
                        ?>
                    </div>

                    <button class="btn" type="submit">Actualizar</button>
                    <a href="/GP-Factura.Pro/pagos" class="btn btn-danger">Cancelar</a>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>

    <script>
        document.querySelector("select[name='id_metodo']").addEventListener("change", function () {
            let v = this.value;
            let box = document.getElementById("campos-extra");
            box.innerHTML = "";

            if (v === "1") { // Efectivo
                box.innerHTML = `
                <label>Recibido Por</label>
                <input type="text" name="recibido_por" placeholder="Nombre de quien recibe" required>
            `;
            }
            if (v === "2") { // Transferencia
                box.innerHTML = `
                <label>No. Transacción / Comprobante</label>
                <input type="text" name="numero_transaccion" placeholder="Número de transacción" required>
                <label>Banco Origen</label>
                <input type="text" name="banco_origen" placeholder="Banco origen" required>
                <label>Banco Destino</label>
                <input type="text" name="banco_destino" placeholder="Banco destino" required>
            `;
            }
            if (v === "3") { // Tarjeta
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
            }
        });
    </script>
</body>

</html>