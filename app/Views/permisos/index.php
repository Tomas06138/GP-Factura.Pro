<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permisos | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Gestión de Permisos</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Controla qué pueden hacer los usuarios</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/permisos/crear" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Crear Permiso
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div class="section-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Módulo</th>
                            <th>Acción</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($permisos)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px; color: var(--text-muted);">
                                    No hay permisos configurados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($permisos as $p): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span class="badge" style="background: #f5f6f8; border: 1px solid #e3e6ea;">
                                                #<?= htmlspecialchars($p['id_usuario']) ?>
                                            </span>
                                            <span style="font-weight: 500; font-size: 0.9rem;">
                                                <?= htmlspecialchars($p['nombre_usuario'] ?? 'Desconocido') ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td style="font-weight: 500;"><?= htmlspecialchars($p['modulo']) ?></td>
                                    <td><?= htmlspecialchars($p['accion']) ?></td>
                                    <td>
                                        <?php if ($p['permitido']): ?>
                                            <span class="badge badge-success">Permitido</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Denegado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="<?= BASE_URL ?>/permisos/editar?id=<?= $p['id_permiso'] ?>"
                                            class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="<?= BASE_URL ?>/permisos/eliminar" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $p['id_permiso'] ?>">
                                            <button type="submit" onclick="return confirm('¿Eliminar este permiso?')"
                                                class="btn btn-outline"
                                                style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>