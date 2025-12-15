<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Categorías | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-tags"></i> Gestión de Categorías</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar esta categoría porque tiene productos asociados.
            </div>
        <?php endif; ?>

        <div class="container two-col">
            <div class="card">
                <h3>Agregar Categoría</h3>
                <form method="post" action="<?= BASE_URL ?>/categorias/guardar">
                    <label>Nombre de la Categoría</label>
                    <input name="nombre_categoria" placeholder="Ej: Electrónica, Alimentos, Servicios" required>
                    <button class="btn save" type="submit">Guardar</button>
                </form>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $c): ?>
                        <tr>
                            <td><?= $c['id_categoria'] ?></td>
                            <td><?= htmlspecialchars($c['nombre_categoria']) ?></td>
                            <td>
                                <a class="btn edit" href="<?= BASE_URL ?>/categorias/editar?id=<?= $c['id_categoria'] ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a class="btn delete"
                                    href="<?= BASE_URL ?>/categorias/eliminar?id=<?= $c['id_categoria'] ?>"
                                    onclick="return confirm('¿Eliminar categoría?')">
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