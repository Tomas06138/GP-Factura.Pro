<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | GP-Factura.Pro</title>
    <!-- Modern SaaS CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <!-- Header -->
        <div class="top-header">
            <div>
                <h1 class="page-title">Panel de Control</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Resumen general de tu negocio</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div class="dashboard-grid">

            <!-- ZONE A: Key Metrics (KPIs) -->
            <div class="kpi-container">
                <!-- KPI 1: Ventas Mes -->
                <div class="kpi-card">
                    <span class="kpi-title">Ventas del Mes</span>
                    <span class="kpi-value">$<?= number_format($total_facturado_mes, 0, ',', '.') ?></span>
                    <div class="kpi-trend trend-up">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                        <span>Total con impuestos</span>
                    </div>
                </div>

                <!-- KPI 2: Facturas Emitidas -->
                <div class="kpi-card">
                    <span class="kpi-title">Facturas Emitidas</span>
                    <span class="kpi-value"><?= $total_facturas_mes ?></span>
                    <div class="kpi-trend" style="color: var(--secondary-color);">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>En el presente mes</span>
                    </div>
                </div>

                <!-- KPI 3: Impuestos del Mes -->
                <div class="kpi-card">
                    <span class="kpi-title">Impuestos del Mes</span>
                    <span class="kpi-value">$<?= number_format($impuestos_mes, 0, ',', '.') ?></span>
                    <div class="kpi-trend" style="color: #faad14;">
                        <i class="fa-solid fa-percent"></i>
                        <span>Subtotal: $<?= number_format($subtotal_mes, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- ZONE B: Quick Actions -->
            <div class="section-card"
                style="padding: var(--spacing-md); background: transparent; border: none; box-shadow: none; margin-bottom: 0;">
                <h3 class="section-title" style="margin-bottom: var(--spacing-md);">Acciones Rápidas</h3>
                <div class="actions-container">
                    <?php if (tiene_permiso('facturas', 'editar')): ?>
                        <a href="<?= BASE_URL ?>/facturas/crear" class="btn btn-primary">
                            <i class="fa-solid fa-plus"></i> Nueva Factura
                        </a>
                    <?php endif; ?>

                    <?php if (tiene_permiso('pagos', 'editar')): ?>
                        <a href="<?= BASE_URL ?>/pagos/crear" class="btn btn-outline" style="background: white;">
                            <i class="fa-solid fa-hand-holding-dollar"></i> Registrar Pago
                        </a>
                    <?php endif; ?>

                    <?php if (tiene_permiso('clientes', 'editar')): ?>
                        <a href="<?= BASE_URL ?>/clientes/crear" class="btn btn-outline" style="background: white;">
                            <i class="fa-solid fa-user-plus"></i> Nuevo Cliente
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ZONE C: System Status (Aggregated due to backend limits) -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title">Estado del Sistema</h3>
                    <a href="<?= BASE_URL ?>/resolucion" style="font-size: 0.85rem; color: var(--primary-color);">Ver
                        Resolución</a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Concepto</th>
                                <th>Estado / Cantidad</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resolucion): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div
                                                style="width: 32px; height: 32px; background: #e6f7ff; color: #1890ff; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fa-solid fa-certificate"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight: 500;">Resolución DIAN</div>
                                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                                    <?= htmlspecialchars($resolucion['numero_resolucion']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">Vigente</span>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/resolucion"
                                            style="color: var(--primary-color); font-size: 0.85rem;">Gestionar</a>
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div
                                            style="width: 32px; height: 32px; background: #f6ffed; color: #52c41a; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-users"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 500;">Base de Clientes</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 600;"><?= $clientes_registrados ?></span> clientes
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/clientes"
                                        style="color: var(--primary-color); font-size: 0.85rem;">Ver lista</a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div
                                            style="width: 32px; height: 32px; background: #fff7e6; color: #faad14; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-box-open"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 500;">Inventario</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 600;"><?= $productos_registrados ?></span> productos
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/productos"
                                        style="color: var(--primary-color); font-size: 0.85rem;">Inventario</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if ($total_facturas_mes == 0): ?>
                    <div
                        style="padding: 24px; text-align: center; border: 1px dashed var(--border-color); border-radius: 8px; margin-top: 16px; background: #fafafa;">
                        <p style="color: var(--text-muted); margin-bottom: 8px;">Aún no tienes facturas este mes.</p>
                        <a href="<?= BASE_URL ?>/facturas/crear" style="font-weight: 500; color: var(--primary-color);">Cree
                            la primera factura &rarr;</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>

</html>