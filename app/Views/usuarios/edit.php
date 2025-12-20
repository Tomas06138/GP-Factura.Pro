<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Usuario</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Actualiza las credenciales y rol del usuario</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/usuarios" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 600px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/usuarios/actualizar?id=<?= $usuario['id_usuario'] ?>">

                    <div class="form-group">
                        <label>Nombre de Usuario</label>
                        <input type="text" name="nombre_usuario"
                            value="<?= htmlspecialchars($usuario['nombre_usuario']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Rol de Acceso</label>
                        <select name="rol">
                            <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador
                            </option>
                            <option value="consultor" <?= $usuario['rol'] == 'consultor' ? 'selected' : '' ?>>Consultor
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Contraseña <small style="color: var(--text-muted); font-weight: normal;">(Dejar en blanco
                                para no cambiar)</small></label>
                        <input type="password" name="password" placeholder="******">
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Usuario
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</body>

</html>