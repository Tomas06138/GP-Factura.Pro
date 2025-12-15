<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Productos | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fas fa-shopping-cart"></i> Gestión de Productos</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar este producto porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="container two-col">
            <!-- FORMULARIO AGREGAR PRODUCTO -->
            <div class="card">
                <h3>Agregar Producto</h3>
                <form method="post" action="<?= BASE_URL ?>/productos/guardar">
                    <label>Código del Producto (Automático)</label>
                    <input name="codigo_producto" value="<?= $nextProductCode ?>" readonly style="background-color: #e9ecef;">

                    <label>Nombre del Producto</label>
                    <input name="nombre_producto" placeholder="Nombre del producto" required>

                    <label>Descripción</label>
                    <input name="descripcion" placeholder="Descripción">

                    <label>Precio</label>
                    <input type="number" step="0.01" name="precio" placeholder="Precio" required>

                    <label>Stock</label>
                    <input type="number" name="stock" placeholder="Stock" required>

                    <label>Tipo</label>
                    <select name="tipo" required>
                        <option value="producto">Producto</option>
                        <option value="servicio">Servicio</option>
                    </select>

                    <label>Categoría</label>
                    <select name="id_categoria" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>">
                                <?= htmlspecialchars($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button class="btn save" type="submit">Guardar</button>
                </form>
            </div>

            <!-- TABLA PRODUCTOS -->
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?= $p['id_producto'] ?></td>
                            <td><?= htmlspecialchars($p['codigo_producto']) ?></td>
                            <td><?= htmlspecialchars($p['nombre_producto']) ?></td>
                            <td><?= htmlspecialchars($p['nombre_categoria'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($p['descripcion']) ?></td>
                            <td><?= number_format($p['precio'], 2) ?></td>
                            <td><?= htmlspecialchars($p['stock']) ?></td>
                            <td><?= htmlspecialchars($p['tipo']) ?></td>
                            <td>
                                <a class="btn edit" href="<?= BASE_URL ?>/productos/editar?id=<?= $p['id_producto'] ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a class="btn delete" href="<?= BASE_URL ?>/productos/eliminar?id=<?= $p['id_producto'] ?>"
                                    onclick="return confirm('¿Eliminar producto?')">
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