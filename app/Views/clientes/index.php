<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Clientes | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <header>
            <h1><i class="fa-solid fa-users"></i> Gestión de Clientes</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar este cliente porque tiene facturas asociadas.
            </div>
        <?php endif; ?>

        <div class="container two-col">

            <!-- FORMULARIO CREAR CLIENTE -->
            <?php if (tiene_permiso('Clientes', 'editar')): ?>
                <div class="card">
                    <h3>Agregar Cliente</h3>

                    <form method="post" action="<?= BASE_URL ?>/clientes/guardar">

                        <label>Usuario (opcional)</label>
                        <select name="id_usuario">
                            <option value="">-- Ninguno --</option>
                            <?php foreach ($usuarios as $u): ?>
                                <option value="<?= $u['id_usuario'] ?>">
                                    <?= htmlspecialchars($u['nombre_usuario']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <input name="nombre_cliente" placeholder="Nombre cliente" required>
                        <input name="tipo_doc" placeholder="Tipo documento">
                        <input name="numero_doc" placeholder="Número documento">
                        <input name="direccion" placeholder="Dirección">
                        <input name="telefono" placeholder="Teléfono">
                        <input name="email" type="email" placeholder="Correo electrónico">

                        <button class="btn" type="submit">Guardar</button>
                    </form>
                </div>
            <?php endif; ?>

            <!-- TABLA CLIENTES -->
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Documento</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><?= $c['id_cliente'] ?></td>
                            <td><?= htmlspecialchars($c['nombre_usuario'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($c['nombre_cliente']) ?></td>
                            <td><?= htmlspecialchars($c['tipo_doc'] . ' ' . $c['numero_doc']) ?></td>
                            <td><?= htmlspecialchars($c['direccion']) ?></td>
                            <td><?= htmlspecialchars($c['telefono']) ?></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>

                            <td>
                                <?php if (tiene_permiso('Clientes', 'editar')): ?>
                                    <a class="btn" href="<?= BASE_URL ?>/clientes/editar?id=<?= $c['id_cliente'] ?>">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                <?php endif; ?>

                                <?php if (tiene_permiso('Clientes', 'eliminar')): ?>
                                    <a class="btn btn-danger"
                                        href="<?= BASE_URL ?>/clientes/eliminar?id=<?= $c['id_cliente'] ?>"
                                        onclick="return confirm('¿Eliminar cliente?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                <?php endif; ?>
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