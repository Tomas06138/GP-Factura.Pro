<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Pagos | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-bag-shopping"></i> Gestión de Pagos</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar este pago porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="container" style="margin-bottom: 20px;">
            <!-- Search Card -->
            <div class="card"
                style="padding: 50px 20px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <h3 style="margin-bottom: 20px; color: #555;"><i class="fa-solid fa-search"></i> Buscar Pago</h3>
                <form action="<?= BASE_URL ?>/pagos" method="get"
                    style="width: 100%; max-width: 300px; position: relative;">
                    <input type="text" name="q" placeholder="Buscar por referencia..."
                        value="<?= htmlspecialchars($q ?? '') ?>"
                        style="width: 100%; padding: 12px 40px 12px 15px; border-radius: 25px; border: 1px solid #ddd; outline: none; box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);">
                    <button type="submit"
                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #888;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <?php if (!empty($q)): ?>
                        <a href="<?= BASE_URL ?>/pagos"
                            style="position: absolute; right: 35px; top: 50%; transform: translateY(-50%); color: #999;"
                            title="Limpiar">
                            <i class="fa-solid fa-times"></i>
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Create Card -->
            <a class="card" href="<?= BASE_URL ?>/pagos/crear"
                style="text-decoration:none; display:flex; flex-direction: column; align-items: center; justify-content: center; padding: 50px 20px;">
                <h3 style="color: #777; margin: 0;">+ Registrar Nuevo Pago</h3>
                <p style="color: #777; margin-top: 10px;">Crear un nuevo registro</p>
            </a>
        </div>

        <div class="container">
            <!-- Table Container -->

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Factura</th>
                        <th>Método</th>
                        <th>Detalles</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                        <th>Referencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pagos)): ?>
                        <tr>
                            <td colspan="8" style="text-align:center;">No hay pagos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pagos as $p): ?>
                            <?php
                            // Logic for details display
                            $detallesStr = '';
                            // Check ID or Name logic. Assuming id 1=efectivo, 2=transferencia, 3=tarjeta from previous contexts or just use fields if present
                            if (!empty($p['numero_transaccion'])) {
                                $detallesStr .= "Tx: {$p['numero_transaccion']}<br>Origin: {$p['banco_origen']}";
                            } elseif (!empty($p['numero_tarjeta'])) {
                                $detallesStr .= "Card: **** " . substr($p['numero_tarjeta'], -4) . "<br>Titular: {$p['titular_tarjeta']}";
                            } elseif (!empty($p['recibido_por'])) {
                                $detallesStr .= "Recibe: {$p['recibido_por']}";
                            }
                            ?>
                            <tr>
                                <td><?= $p['id_pago'] ?></td>
                                <td><?= htmlspecialchars($p['numero_factura'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($p['nombre_metodo'] ?? '-') ?></td>
                                <td style="font-size: 0.9em; color: #555;"><?= $detallesStr ?></td>
                                <td>$<?= number_format($p['monto'], 2) ?></td>
                                <td><?= htmlspecialchars($p['fecha_pago']) ?></td>
                                <td><strong><?= htmlspecialchars($p['referencia'] ?? '-') ?></strong></td>
                                <td>
                                    <a class="btn edit" href="<?= BASE_URL ?>/pagos/editar?id=<?= $p['id_pago'] ?>">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a class="btn delete" href="<?= BASE_URL ?>/pagos/eliminar?id=<?= $p['id_pago'] ?>"
                                        onclick="return confirm('¿Eliminar pago?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>