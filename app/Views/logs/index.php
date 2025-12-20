<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log de Actividad | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Log de Actividad</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Registro completo de acciones del sistema</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <!-- Retention Settings Form -->
                <form action="<?= BASE_URL ?>/actividad/settings" method="POST" style="margin: 0;">
                    <div
                        style="display: flex; align-items: center; gap: 8px; background: #fff; padding: 4px 10px; border: 1px solid var(--border-color); border-radius: 6px;">
                        <label for="retention_days"
                            style="font-size: 0.85rem; color: var(--text-muted); font-weight: 500; margin: 0;">
                            <i class="fas fa-history"></i> Historial:
                        </label>
                        <select name="retention_days" id="retention_days" onchange="this.form.submit()"
                            style="border: none; background: transparent; font-size: 0.85rem; color: var(--text-main); font-weight: 600; cursor: pointer; outline: none;">
                            <option value="0" <?= (isset($retention) && $retention == 0) ? 'selected' : '' ?>>Nunca
                            </option>
                            <option value="7" <?= (isset($retention) && $retention == 7) ? 'selected' : '' ?>>7 días
                            </option>
                            <option value="30" <?= (isset($retention) && $retention == 30) ? 'selected' : '' ?>>30 días
                            </option>
                            <option value="60" <?= (isset($retention) && $retention == 60) ? 'selected' : '' ?>>60 días
                            </option>
                        </select>
                    </div>
                </form>

                <button id="mark-read-btn" class="btn btn-outline" style="height: 40px;">
                    <i class="fa-solid fa-check-double"></i> Marcar todo leído
                </button>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div class="section-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Módulo</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    No hay actividad registrada.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <?php
                                $actionClass = 'badge-secondary'; // Default gray
                                $actionLower = strtolower($log['action']);
                                if (strpos($actionLower, 'crear') !== false)
                                    $actionClass = 'badge-success';
                                if (strpos($actionLower, 'editar') !== false || strpos($actionLower, 'actualizar') !== false)
                                    $actionClass = 'badge-primary'; // Blue for updates
                                if (strpos($actionLower, 'eliminar') !== false || strpos($actionLower, 'borrar') !== false)
                                    $actionClass = 'badge-danger';

                                // Custom badge style for primary blue if not in CSS
                                $badgeStyle = "";
                                if ($actionClass === 'badge-primary') {
                                    $badgeStyle = "background-color: #e6f7ff; color: #1890ff; border: 1px solid #91d5ff;";
                                }
                                ?>
                                <tr class="<?= $log['is_read'] == 0 ? 'unread-row' : '' ?>">
                                    <td style="white-space: nowrap; font-variant-numeric: tabular-nums;">
                                        <?= date('d/m/Y H:i', strtotime($log['created_at'])) ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px;">
                                                <?= strtoupper(substr($log['nombre_usuario'] ?? '?', 0, 1)) ?>
                                            </div>
                                            <span
                                                style="font-weight: 500; font-size: 0.95rem;"><?= htmlspecialchars($log['nombre_usuario'] ?? 'Sistema') ?></span>
                                        </div>
                                    </td>
                                    <td><span
                                            style="font-size: 0.9rem; color: var(--secondary-color);"><?= ucfirst($log['module']) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $actionClass ?>" style="<?= $badgeStyle ?>">
                                            <?= ucfirst($log['action']) ?>
                                        </span>
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 0.9rem;"><?= $log['description'] ?></td>
                                    <td
                                        style="font-family: 'Monaco', 'Consolas', monospace; font-size: 0.8rem; color: var(--text-muted);">
                                        <?= $log['ip_address'] ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <style>
        .unread-row {
            background-color: #f8fdff;
        }

        .unread-row td {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Table enhancements */
        .table th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            background-color: #fcfcfc;
        }
    </style>

    <script>
        document.getElementById('mark-read-btn').addEventListener('click', function () {
            fetch('<?= BASE_URL ?>/api/notifications/mark-read')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        });
    </script>
</body>

</html>