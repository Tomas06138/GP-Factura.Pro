<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Empresas | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->

    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fas fa-building"></i> Gestión de Empresas</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar esta empresa porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="container two-col">
            <div class="card">
                <h3>Registrar Empresa</h3>
                <form method="post" action="<?= BASE_URL ?>/empresas/guardar">
                    <label>NIT</label>
                    <input name="nit" placeholder="NIT" required>

                    <label>Razón Social</label>
                    <input name="razon_social" placeholder="Razón social" required>

                    <label>Dirección</label>
                    <input name="direccion" placeholder="Dirección">

                    <label>Teléfono</label>
                    <input name="telefono" placeholder="Teléfono">

                    <label>Correo Electrónico</label>
                    <input name="email" type="email" placeholder="Correo electrónico">

                    <button class="btn save" type="submit">Guardar</button>
                </form>
            </div>

            <!-- TABLA DE EMPRESAS -->
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIT</th>
                        <th>Razón Social</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($empresas as $e): ?>
                        <tr>
                            <td><?= $e['id_empresa'] ?></td>
                            <td><?= htmlspecialchars($e['nit']) ?></td>
                            <td><?= htmlspecialchars($e['razon_social']) ?></td>
                            <td><?= htmlspecialchars($e['direccion']) ?></td>
                            <td><?= htmlspecialchars($e['telefono']) ?></td>
                            <td><?= htmlspecialchars($e['email']) ?></td>
                            <td>
                                <a class="btn edit" href="<?= BASE_URL ?>/empresas/editar?id=<?= $e['id_empresa'] ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a class="btn delete" href="<?= BASE_URL ?>/empresas/eliminar?id=<?= $e['id_empresa'] ?>"
                                    onclick="return confirm('¿Eliminar empresa?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>