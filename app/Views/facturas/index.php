<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Facturas | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-file-invoice"></i> Listado de Facturas</h1>
            <div style="height: 80px; width: 1550px"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar esta factura porque tiene pagos asociados o detalles
                registrados.
            </div>
        <?php endif; ?>

        <div class="container">
            <a class="card" href="<?= BASE_URL ?>/facturas/crear"
                style="text-decoration:none; display:block; text-align:center; cursor:pointer;">
                <h3><i class="fa-solid fa-plus"></i> Crear Nueva Factura</h3>
            </a>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>Empresa</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Productos</th>
                        <th>Cantidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($facturas)): ?>
                        <tr>
                            <td colspan="10" style="text-align:center;">No hay facturas registradas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($facturas as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['id_factura']) ?></td>
                                <td><?= htmlspecialchars($r['numero_factura']) ?></td>
                                <td><?= htmlspecialchars($r['empresa'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($r['cliente'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($r['fecha_emision'] ?? '—') ?></td>
                                <td>$<?= number_format($r['total'] ?? 0, 2) ?></td>
                                <td><?= htmlspecialchars($r['estado'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($r['productos'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($r['cantidad_total'] ?? '0') ?> unidades</td>
                                <td>
                                    <a class="btn edit" href="<?= BASE_URL ?>/facturas/editar?id=<?= $r['id_factura'] ?>"
                                        title="Editar factura">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <a class="btn delete" href="<?= BASE_URL ?>/facturas/eliminar?id=<?= $r['id_factura'] ?>"
                                        onclick="return confirm('¿Eliminar factura?')" title="Eliminar">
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