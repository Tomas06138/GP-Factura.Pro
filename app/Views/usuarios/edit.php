<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Usuario | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1> <i class="fa-solid fa-user"></i> Editar Usuario</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="<?= BASE_URL ?>/usuarios/actualizar?id=<?= $usuario['id_usuario'] ?>">
                    <label>Nombre de usuario</label>
                    <input name="nombre_usuario" value="<?= htmlspecialchars($usuario['nombre_usuario']) ?>" required>

                    <label>Contraseña (Dejar en blanco para no cambiar)</label>
                    <input type="password" name="password">

                    <label>Correo electrónico</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

                    <label>Rol</label>
                    <select name="rol">
                        <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
                        <option value="consultor" <?= $usuario['rol'] == 'consultor' ? 'selected' : '' ?>>Consultor
                        </option>
                    </select>

                    <button class="btn" type="submit">Actualizar</button>
                    <a href="<?= BASE_URL ?>/usuarios" class="btn btn-danger">Cancelar</a>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>