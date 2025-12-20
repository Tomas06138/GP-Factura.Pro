<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto | GP-Factura.Pro</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <!-- HEADER SUPERIOR -->
        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Producto</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">
                    Actualiza la información del producto
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/productos" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <!-- CARD CENTRADA -->
        <div style="max-width: 700px; margin: 0 auto;">
            <div class="section-card">

                <form method="post" action="<?= BASE_URL ?>/productos/actualizar?id=<?= $producto['id_producto'] ?>">

                    <div class="form-group">
                        <label>Código</label>
                        <input type="text" name="codigo_producto"
                            value="<?= htmlspecialchars($producto['codigo_producto']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Nombre del Producto</label>
                        <input type="text" name="nombre_producto"
                            value="<?= htmlspecialchars($producto['nombre_producto']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Descripción</label>
                        <input type="text" name="descripcion" value="<?= htmlspecialchars($producto['descripcion']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Precio</label>
                        <input type="number" step="0.01" name="precio"
                            value="<?= htmlspecialchars($producto['precio']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" required>
                            <option value="producto" <?= $producto['tipo'] == 'producto' ? 'selected' : '' ?>>Producto
                            </option>
                            <option value="servicio" <?= $producto['tipo'] == 'servicio' ? 'selected' : '' ?>>Servicio
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Categoría</label>
                        <select name="id_categoria" required>
                            <option value="">Seleccionar categoría</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>"
                                    <?= $cat['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nombre_categoria']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Producto
                        </button>
                        <a href="<?= BASE_URL ?>/productos" class="btn btn-outline">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</body>

</html>