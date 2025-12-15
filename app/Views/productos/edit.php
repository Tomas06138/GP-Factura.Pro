<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Producto | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fas fa-shopping-cart"></i> Editar Producto</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="<?= BASE_URL ?>/productos/actualizar?id=<?= $producto['id_producto'] ?>">

                    <label>Código</label>
                    <input name="codigo_producto" value="<?= htmlspecialchars($producto['codigo_producto']) ?>"
                        required>

                    <label>Nombre Producto</label>
                    <input name="nombre_producto" value="<?= htmlspecialchars($producto['nombre_producto']) ?>"
                        required>

                    <label>Descripción</label>
                    <input name="descripcion" value="<?= htmlspecialchars($producto['descripcion']) ?>">

                    <label>Precio</label>
                    <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>"
                        required>

                    <label>Stock</label>
                    <input type="number" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>

                    <label>Tipo</label>
                    <select name="tipo" required>
                        <option value="producto" <?= $producto['tipo'] == 'producto' ? 'selected' : '' ?>>Producto</option>
                        <option value="servicio" <?= $producto['tipo'] == 'servicio' ? 'selected' : '' ?>>Servicio</option>
                    </select>

                    <label>Categoría</label>
                    <select name="id_categoria" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>" <?= $cat['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button class="btn" type="submit">Actualizar</button>
                    <a href="<?= BASE_URL ?>/productos" class="btn btn-danger">Cancelar</a>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>