<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Permiso | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Permiso</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Modifica los permisos asignados</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/permisos" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 600px; margin: 0 auto;">
            <div class="section-card">
                <form action="<?= BASE_URL ?>/permisos/actualizar?id=<?= $permiso['id_permiso'] ?>" method="POST">

                    <div class="form-group">
                        <label>Usuario</label>
                        <select name="id_usuario" required>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?= $usuario['id_usuario'] ?>"
                                    <?= $usuario['id_usuario'] == $permiso['id_usuario'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($usuario['nombre_usuario']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Módulo</label>
                        <select name="modulo" required>
                            <?php foreach ($modulos as $modulo): ?>
                                <option value="<?= $modulo ?>" <?= $modulo == $permiso['modulo'] ? 'selected' : '' ?>>
                                    <?= ucfirst($modulo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Acción</label>
                        <select name="accion" required>
                            <option value="ver" <?= $permiso['accion'] == 'ver' ? 'selected' : '' ?>>Ver</option>
                            <option value="crear" <?= $permiso['accion'] == 'crear' ? 'selected' : '' ?>>Crear</option>
                            <option value="editar" <?= $permiso['accion'] == 'editar' ? 'selected' : '' ?>>Editar</option>
                            <option value="eliminar" <?= $permiso['accion'] == 'eliminar' ? 'selected' : '' ?>>Eliminar
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Permitido</label>
                        <select name="permitido" required>
                            <option value="1" <?= $permiso['permitido'] == 1 ? 'selected' : '' ?>>Sí</option>
                            <option value="0" <?= $permiso['permitido'] == 0 ? 'selected' : '' ?>>No</option>
                        </select>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Permiso
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</body>

</html>