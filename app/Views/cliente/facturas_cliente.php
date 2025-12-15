<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Mis Facturas - GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <h2>GP-Factura.Pro</h2>
        <a href="/GP-Factura.Pro/cliente/facturas"><i class="fa-solid fa-file-invoice"></i> Mis Facturas</a>
        <form method="post" action="/GP-Factura.Pro/logout">
            <button class="logout">Cerrar sesión</button>
        </form>
    </div>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-file-invoice"></i> Mis Facturas</h1>
            <p>Bienvenid@, <strong><?= htmlspecialchars($user['nombre_usuario']) ?></strong>
                (<?= htmlspecialchars($user['rol']) ?>)</p>
        </header>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Número Factura</th>
                    <th>Cliente</th>
                    <th>Fecha Emisión</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($facturas)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No hay facturas registradas</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($facturas as $factura): ?>
                        <tr>
                            <td><?= htmlspecialchars($factura['id_factura']) ?></td>
                            <td><?= htmlspecialchars($factura['numero_factura']) ?></td>
                            <td><?= htmlspecialchars($factura['cliente_nombre'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($factura['fecha_emision']) ?></td>
                            <td>$<?= number_format($factura['total'], 0, ',', '.') ?></td>
                            <td>
                                <a href="/GP-Factura.Pro/facturas/pdf?id=<?= $factura['id_factura'] ?>" class="btn edit">
                                    <i class="fa-solid fa-file-pdf"></i> PDF
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | GP-Factura.Pro
        </footer>
    </div>
</body>

</html>