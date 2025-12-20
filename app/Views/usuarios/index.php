<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .split-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 20px;
        }

        @media (max-width: 1024px) {
            .split-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Gestión de Usuarios</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Control de acceso al sistema</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar este usuario
                porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="split-layout">

            <!-- FORMULARIO -->
            <?php if ($puede_crear): ?>
                <div>
                    <div class="section-card">
                        <h3 class="section-title"><i class="fa-solid fa-user-plus"></i> Nuevo Usuario</h3>
                        <form method="post" action="<?= BASE_URL ?>/usuarios/guardar">

                            <div class="form-group">
                                <label>Nombre de Usuario</label>
                                <input type="text" name="nombre_usuario" placeholder="Ej. jperez" required>
                            </div>

                            <div class="form-group">
                                <label>Correo Electrónico</label>
                                <input type="email" name="email" placeholder="correo@ejemplo.com" required>
                            </div>

                            <div class="form-group">
                                <label>Contraseña</label>
                                <input type="password" name="password" placeholder="******" required>
                            </div>

                            <div class="form-group">
                                <label>Rol de Acceso</label>
                                <select name="rol">
                                    <option value="admin">Administrador</option>
                                    <option value="consultor">Consultor</option>
                                </select>
                            </div>

                            <button class="btn btn-primary" style="width: 100%;" type="submit">
                                <i class="fa-solid fa-save"></i> Crear Usuario
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- TABLA -->
            <div>
                <div class="section-card">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th style="text-align: right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($usuarios)): ?>
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay usuarios registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($usuarios as $u): ?>
                                        <tr>
                                            <td style="font-weight: 500;">
                                                <i class="fa-solid fa-user-circle"
                                                    style="color: var(--text-muted); margin-right: 5px;"></i>
                                                <?= htmlspecialchars($u['nombre_usuario']) ?>
                                            </td>
                                            <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                            <td>
                                                <span class="badge"
                                                    style="<?= $u['rol'] == 'admin' ? 'background:#e6fffa; color:#0d9488;' : 'background:#f0f9ff; color:#0369a1;' ?>">
                                                    <?= htmlspecialchars(ucfirst($u['rol'])) ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <?php if ($puede_editar): ?>
                                                    <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                                        href="<?= BASE_URL ?>/usuarios/editar?id=<?= $u['id_usuario'] ?>">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($puede_eliminar): ?>
                                                    <a class="btn btn-outline"
                                                        style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                                        href="<?= BASE_URL ?>/usuarios/eliminar?id=<?= $u['id_usuario'] ?>"
                                                        onclick="return confirm('¿Eliminar usuario?')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>