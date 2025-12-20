<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Gestión de Pagos</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Historial y registro de recaudos</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/pagos/crear" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Registrar Nuevo Pago
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar este pago
                porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="section-card">

            <!-- Barra de búsqueda y filtros (simple) -->
            <div
                style="display: flex; gap: 10px; margin-bottom: 20px; align-items: center; background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e3e6ea;">
                <form action="<?= BASE_URL ?>/pagos" method="get"
                    style="display: flex; gap: 10px; flex: 1; align-items: center;">
                    <div style="position: relative; flex: 1; max-width: 400px;">
                        <i class="fa-solid fa-magnifying-glass"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="q" placeholder="Buscar por referencia..."
                            value="<?= htmlspecialchars($q ?? '') ?>"
                            style="width: 100%; padding: 10px 10px 10px 35px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; transition: all 0.2s;">
                    </div>
                    <button type="submit" class="btn btn-outline" style="padding: 10px 15px;">Buscar</button>

                    <?php if (!empty($q)): ?>
                        <a href="<?= BASE_URL ?>/pagos" class="btn btn-outline" style="color: var(--text-muted);">
                            <i class="fa-solid fa-times"></i> Limpiar
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ref.</th>
                            <th>Factura</th>
                            <th>Método</th>
                            <th>Detalle</th>
                            <th>Fecha</th>
                            <th>Monto</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pagos)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    <div style="margin-bottom: 10px; font-size: 2rem; color: #d1d5db;"><i
                                            class="fa-regular fa-money-bill-1"></i></div>
                                    No se encontraron pagos registrados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pagos as $p): ?>
                                <?php
                                $detallesStr = '';
                                if (!empty($p['numero_transaccion'])) {
                                    $detallesStr = "<div><span class='badge' style='font-size: 0.75rem; background: #f0fdf4; color: #166534;'>Tx: " . htmlspecialchars($p['numero_transaccion']) . "</span></div><div style='font-size: 0.8rem; color: var(--text-muted);'>" . htmlspecialchars($p['banco_origen']) . "</div>";
                                } elseif (!empty($p['numero_tarjeta'])) {
                                    $detallesStr = "<div><span class='badge' style='font-size: 0.75rem; background: #eff6ff; color: #1e40af;'>**** " . substr($p['numero_tarjeta'], -4) . "</span></div><div style='font-size: 0.8rem; color: var(--text-muted);'>" . htmlspecialchars($p['titular_tarjeta']) . "</div>";
                                } elseif (!empty($p['recibido_por'])) {
                                    $detallesStr = "<div><i class='fa-solid fa-user-check'></i> " . htmlspecialchars($p['recibido_por']) . "</div>";
                                } else {
                                    $detallesStr = "<span style='color: var(--text-muted);'>-</span>";
                                }
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($p['referencia'] ?? '-') ?></strong></td>
                                    <td>
                                        <a href="#"
                                            style="color: var(--primary-color); font-weight: 500; text-decoration: none;">
                                            <?= htmlspecialchars($p['numero_factura'] ?? '-') ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($p['nombre_metodo'] ?? '-') ?></td>
                                    <td><?= $detallesStr ?></td>
                                    <td><?= htmlspecialchars($p['fecha_pago']) ?></td>
                                    <td style="font-weight: 700;">$<?= number_format($p['monto'], 0, ',', '.') ?></td>
                                    <td style="text-align: right;">
                                        <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                            href="<?= BASE_URL ?>/pagos/editar?id=<?= $p['id_pago'] ?>">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a class="btn btn-outline"
                                            style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                            href="<?= BASE_URL ?>/pagos/eliminar?id=<?= $p['id_pago'] ?>"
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

        </div>

    </div>
</body>

</html>