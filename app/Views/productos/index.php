<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .split-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 20px;
        }

        @media (max-width: 1024px) {
            .split-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Gestión de Productos</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Administra tu inventario y servicios</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar este producto
                porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="section-card" style="margin-bottom: 20px;">
            <div
                style="display: flex; gap: 10px; align-items: center; background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e3e6ea;">
                <form action="<?= BASE_URL ?>/productos" method="get"
                    style="display: flex; gap: 10px; flex: 1; align-items: center;">
                    <div style="position: relative; flex: 1; max-width: 400px;">
                        <i class="fa-solid fa-magnifying-glass"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="q" placeholder="Buscar por Código..."
                            value="<?= htmlspecialchars($q ?? '') ?>"
                            style="width: 100%; padding: 10px 10px 10px 35px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; transition: all 0.2s;">
                    </div>
                    <button type="submit" class="btn btn-outline" style="padding: 10px 15px;">Buscar</button>

                    <?php if (!empty($q)): ?>
                        <a href="<?= BASE_URL ?>/productos" class="btn btn-outline" style="color: var(--text-muted);">
                            <i class="fa-solid fa-times"></i> Limpiar
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="split-layout">

            <!-- FORMULARIO -->
            <div>
                <div class="section-card">
                    <h3 class="section-title"><i class="fa-solid fa-box-open"></i> Nuevo Producto</h3>
                    <form method="post" action="<?= BASE_URL ?>/productos/guardar">

                        <div class="form-group">
                            <label>Código del Producto</label>
                            <input type="text" name="codigo_producto" value="<?= $nextProductCode ?>" readonly
                                style="background-color: #f5f6f8; color: var(--text-muted);">
                        </div>

                        <div class="form-group">
                            <label>Nombre del Producto</label>
                            <input type="text" name="nombre_producto" placeholder="Ej. Consultoría General" required>
                        </div>

                        <div class="form-group">
                            <label>Descripción</label>
                            <input type="text" name="descripcion" placeholder="Detalles del producto">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label>Precio</label>
                                <input type="number" step="0.01" name="precio" placeholder="0.00" required>
                            </div>
                            <div class="form-group">
                                <label>Stock</label>
                                <input type="number" name="stock" placeholder="0" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Tipo</label>
                            <select name="tipo" required>
                                <option value="producto">Producto</option>
                                <option value="servicio">Servicio</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Categoría</label>
                            <select name="id_categoria" required>
                                <option value="">Seleccionar categoría</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id_categoria'] ?>">
                                        <?= htmlspecialchars($cat['nombre_categoria']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button class="btn btn-primary" style="width: 100%;" type="submit">
                            <i class="fa-solid fa-save"></i> Guardar Producto
                        </button>
                    </form>
                </div>
            </div>

            <!-- LISTADO -->
            <div>
                <div class="section-card">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Cód.</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($productos)): ?>
                                    <tr>
                                        <td colspan="6"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay productos registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($productos as $p): ?>
                                        <tr>
                                            <td><span class="badge"
                                                    style="background: #f5f6f8; border: 1px solid #e3e6ea;"><?= htmlspecialchars($p['codigo_producto']) ?></span>
                                            </td>
                                            <td>
                                                <div style="font-weight: 500;"><?= htmlspecialchars($p['nombre_producto']) ?>
                                                </div>
                                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                                    <?= htmlspecialchars($p['descripcion']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($p['nombre_categoria']): ?>
                                                    <span class="badge"
                                                        style="background: #e6fffb; color: #006d75; border: 1px solid #87e8de;">
                                                        <?= htmlspecialchars($p['nombre_categoria']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td style="font-weight: 600;">$<?= number_format($p['precio'], 0, ',', '.') ?></td>
                                            <td>
                                                <?php if ($p['stock'] > 10): ?>
                                                    <span class="badge badge-success"><?= htmlspecialchars($p['stock']) ?></span>
                                                <?php elseif ($p['stock'] > 0): ?>
                                                    <span class="badge badge-warning"><?= htmlspecialchars($p['stock']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Agotado</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                                    href="<?= BASE_URL ?>/productos/editar?id=<?= $p['id_producto'] ?>">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a class="btn btn-outline"
                                                    style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                                    href="<?= BASE_URL ?>/productos/eliminar?id=<?= $p['id_producto'] ?>"
                                                    onclick="return confirm('¿Eliminar producto?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>