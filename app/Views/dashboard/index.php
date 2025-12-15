<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Panel Principal - Facturación Electrónica</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-house"></i> Panel Principal</h1>
            <p>Bienvenid@, <strong><?= htmlspecialchars($user['nombre_usuario']) ?></strong>
                (<?= htmlspecialchars($user['rol']) ?>)</p>
            <div style="height: 40px;"></div>
        </header>

        <div class="dashboard-cards">
            <?php if (tiene_permiso('facturas', 'ver')): ?>
                <div class="dashboard-card">
                    <h3>Facturas Registradas</h3>
                    <p><?= $total_facturas_mes ?></p>
                    <a href="<?= BASE_URL ?>/facturas">Ver Facturas</a>
                </div>
            <?php endif; ?>

            <?php if (tiene_permiso('productos', 'ver')): ?>
                <div class="dashboard-card">
                    <h3>Productos Registrados</h3>
                    <p><?= $productos_registrados ?></p>
                    <a href="<?= BASE_URL ?>/productos">Ver Productos</a>
                </div>
            <?php endif; ?>

            <?php if (tiene_permiso('usuarios', 'ver')): ?>
                <div class="dashboard-card">
                    <h3>Usuarios Registrados</h3>
                    <p><?= $total_clientes ?></p>
                    <a href="<?= BASE_URL ?>/usuarios">Ver Usuarios</a>
                </div>
            <?php endif; ?>

            <?php if (tiene_permiso('empresas', 'ver')): ?>
                <div class="dashboard-card">
                    <h3>Empresas Registradas</h3>
                    <p><?= $empresas_registradas ?></p>
                    <a href="<?= BASE_URL ?>/empresas">Ver Empresas</a>
                </div>
            <?php endif; ?>

            <?php if (tiene_permiso('pagos', 'ver')): ?>
                <div class="dashboard-card">
                    <h3>Pagos Registrados</h3>
                    <p><?= $pagos_usuarios ?></p>
                    <a href="<?= BASE_URL ?>/pagos">Ver Pagos</a>
                </div>
            <?php endif; ?>

            <?php if (tiene_permiso('clientes', 'ver')): ?>
                <div class="dashboard-card">
                    <h3>Clientes Registrados</h3>
                    <p><?= $clientes_registrados ?></p>
                    <a href="<?= BASE_URL ?>/clientes">Ver Clientes</a>
                </div>
            <?php endif; ?>

            <div class="dashboard-card">
                <h3>Total Facturas Vendidas</h3>
                <p>$<?= number_format($total_facturado_mes, 0, ',', '.') ?></p>
            </div>

            <?php if ($resolucion): ?>
                <div class="dashboard-card">
                    <h3>Resolución DIAN</h3>
                    <p>N° <?= htmlspecialchars($resolucion['numero_resolucion']) ?></p>
                </div>
            <?php endif; ?>


        </div>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>