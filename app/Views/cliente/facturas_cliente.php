<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Facturas - GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!-- SIDEBAR (Unified with Admin) -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="<?= BASE_URL ?>/public/assets/img/logo.jpg" alt="GP-Factura" class="sidebar-logo">
        </div>

        <div class="sidebar-menu">
            <div class="menu-category">Portal Clientes</div>
            <a href="<?= BASE_URL ?>/cliente/facturas" class="active">
                <i class="fa-solid fa-file-invoice"></i> Mis Facturas
            </a>
        </div>

        <div style="padding: 16px; border-top: 1px solid var(--border-color);">
            <form method="post" action="<?= BASE_URL ?>/logout">
                <button class="btn btn-outline"
                    style="width: 100%; border-color: transparent; color: var(--danger-color); justify-content: flex-start;">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-header">
            <div>
                <h1 class="page-title">Bienvenido, <?= htmlspecialchars($user['nombre_usuario']) ?></h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Consulta tu historial de facturas emitidas</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar"><?= strtoupper(substr($user['nombre_usuario'], 0, 1)) ?></div>
                <div style="font-size: 0.9rem; font-weight: 500;"><?= htmlspecialchars($user['nombre_usuario']) ?></div>
            </div>
        </div>

        <div class="section-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>N° Factura</th>
                            <th>Fecha Emisión</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($facturas)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    <i class="fa-regular fa-folder-open"
                                        style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                    No hay facturas registradas en tu historial.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($facturas as $factura): ?>
                                <tr>
                                    <td style="font-weight: 600;">#<?= htmlspecialchars($factura['numero_factura']) ?></td>
                                    <td><?= htmlspecialchars($factura['fecha_emision']) ?></td>
                                    <td style="font-weight: 700;">$<?= number_format($factura['total'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if (($factura['estado'] ?? '') === 'pagada'): ?>
                                            <span class="badge badge-success">Pagada</span>
                                        <?php elseif (($factura['estado'] ?? '') === 'pendiente'): ?>
                                            <span class="badge badge-warning">Pendiente</span>
                                        <?php elseif (($factura['estado'] ?? '') === 'anulada'): ?>
                                            <span class="badge badge-danger">Anulada</span>
                                        <?php else: ?>
                                            <span class="badge"
                                                style="background:#eee; color:#666;"><?= htmlspecialchars($factura['estado'] ?? '—') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="<?= BASE_URL ?>/facturas/pdf?id=<?= $factura['id_factura'] ?>"
                                            class="btn btn-outline" target="_blank"
                                            style="padding: 6px 12px; font-size: 0.85rem;">
                                            <i class="fa-solid fa-file-pdf"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>