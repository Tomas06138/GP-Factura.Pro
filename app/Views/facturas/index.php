<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturas | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Listado de Facturas</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Gestiona tus documentos electrónicos</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/facturas/crear" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Nueva Factura
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar esta factura
                porque tiene pagos asociados o detalles registrados.
            </div>
        <?php endif; ?>

        <div class="section-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Empresa</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Cant.</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($facturas)): ?>
                            <tr>
                                <td colspan="8" style="text-align:center; padding: 30px; color: var(--text-muted);">
                                    <i class="fa-regular fa-folder-open"
                                        style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                                    No hay facturas registradas.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($facturas as $r): ?>
                                <tr>
                                    <td style="font-weight: 500;">
                                        #<?= htmlspecialchars($r['numero_factura']) ?>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">ID:
                                            <?= htmlspecialchars($r['id_factura']) ?>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($r['empresa'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($r['cliente'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($r['fecha_emision'] ?? '—') ?></td>
                                    <td style="font-weight: 600;">$<?= number_format($r['total'] ?? 0, 0, ',', '.') ?></td>
                                    <td>
                                        <?php if (($r['estado'] ?? '') === 'pagada'): ?>
                                            <span class="badge badge-success">Pagada</span>
                                        <?php elseif (($r['estado'] ?? '') === 'pendiente'): ?>
                                            <span class="badge badge-warning">Pendiente</span>
                                        <?php elseif (($r['estado'] ?? '') === 'anulada'): ?>
                                            <span class="badge badge-danger">Anulada</span>
                                        <?php else: ?>
                                            <span class="badge"
                                                style="background:#eee; color:#666;"><?= htmlspecialchars($r['estado'] ?? '—') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($r['cantidad_total'] ?? '0') ?></td>
                                    <td style="text-align: right;">
                                        <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                            href="<?= BASE_URL ?>/facturas/editar?id=<?= $r['id_factura'] ?>" title="Editar">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a class="btn btn-outline"
                                            style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                            href="<?= BASE_URL ?>/facturas/eliminar?id=<?= $r['id_factura'] ?>"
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
        </div>

    </div>
</body>

</html>