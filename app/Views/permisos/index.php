<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Permisos | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <header>
            <h1><i class="fa-solid fa-lock"></i> Gestión de Permisos</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">

                <a href="<?= BASE_URL ?>/permisos/crear" class="btn"
                    style="margin-bottom:15px; background-color: #1e1e2d;">
                    <i class="fa-solid fa-plus"></i> <span style="color:white;">Crear Permiso</span>
                </a>

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ID Usuario</th>
                            <th>Módulo</th>
                            <th>Acción</th>
                            <th>Permitido</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($permisos as $p): ?>
                            <tr>
                                <td><?= $p['id_permiso'] ?></td>
                                <td><?= $p['id_usuario'] ?></td>
                                <td><?= htmlspecialchars($p['modulo']) ?></td>
                                <td><?= htmlspecialchars($p['accion']) ?></td>
                                <td><?= $p['permitido'] ? "Sí" : "No" ?></td>

                                <td>
                                    <a href="<?= BASE_URL ?>/permisos/editar?id=<?= $p['id_permiso'] ?>"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="<?= BASE_URL ?>/permisos/eliminar" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $p['id_permiso'] ?>">
                                        <button type="submit" onclick="return confirm('¿Eliminar este permiso?')"
                                            class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach ?>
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