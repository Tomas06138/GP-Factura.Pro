<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Usuarios | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-user"></i> Gestión de Usuarios</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar este usuario porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="container two-col">
            <?php if ($puede_crear): ?>
                <div class="card form-box">
                    <h3>Agregar Usuario</h3>
                    <form method="post" action="<?= BASE_URL ?>/usuarios/guardar">
                        <label>Nombre de usuario</label>
                        <input name="nombre_usuario" required>
                        <label>Contraseña</label>
                        <input type="password" name="password" required>
                        <label>Correo electrónico</label>
                        <input type="email" name="email" required>
                        <label>Rol</label>
                        <select name="rol">
                            <option value="admin">Administrador</option>
                            <option value="consultor">Consultor</option>
                        </select>
                        <button class="btn save" type="submit">Guardar</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="container table-box">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= $u['id_usuario'] ?></td>
                                <td><?= htmlspecialchars($u['nombre_usuario']) ?></td>
                                <td><?= htmlspecialchars($u['rol']) ?></td>
                                <td>
                                    <?php if ($puede_editar): ?>
                                        <a class="btn edit" href="<?= BASE_URL ?>/usuarios/editar?id=<?= $u['id_usuario'] ?>"><i
                                                class="fa-solid fa-pen-to-square"></i></a>
                                    <?php endif; ?>
                                    <?php if ($puede_eliminar): ?>
                                        <a class="btn delete"
                                            href="<?= BASE_URL ?>/usuarios/eliminar?id=<?= $u['id_usuario'] ?>"
                                            onclick="return confirm('¿Eliminar usuario?')"><i class="fa-solid fa-trash"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>