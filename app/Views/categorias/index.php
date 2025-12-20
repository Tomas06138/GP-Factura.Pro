<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías | GP-Factura.Pro</title>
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
                <h1 class="page-title">Categorías</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Organiza tus productos y servicios</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar esta categoría
                porque tiene productos asociados.
            </div>
        <?php endif; ?>

        <div class="split-layout">

            <!-- FORMULARIO -->
            <div>
                <div class="section-card">
                    <h3 class="section-title"><i class="fa-solid fa-plus-circle"></i> Nueva Categoría</h3>
                    <form method="post" action="<?= BASE_URL ?>/categorias/guardar">
                        <div class="form-group">
                            <label>Nombre de la Categoría</label>
                            <input type="text" name="nombre_categoria" placeholder="Ej: Electrónica" required>
                        </div>
                        <button class="btn btn-primary" style="width: 100%;" type="submit">
                            <i class="fa-solid fa-save"></i> Guardar Categoría
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABLA -->
            <div>
                <div class="section-card">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre de la Categoría</th>
                                    <th style="text-align: right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($categorias)): ?>
                                    <tr>
                                        <td colspan="3"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay categorías registradas.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($categorias as $c): ?>
                                        <tr>
                                            <td><?= $c['id_categoria'] ?></td>
                                            <td style="font-weight: 500;"><?= htmlspecialchars($c['nombre_categoria']) ?></td>
                                            <td style="text-align: right;">
                                                <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                                    href="<?= BASE_URL ?>/categorias/editar?id=<?= $c['id_categoria'] ?>">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a class="btn btn-outline"
                                                    style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                                    href="<?= BASE_URL ?>/categorias/eliminar?id=<?= $c['id_categoria'] ?>"
                                                    onclick="return confirm('¿Eliminar categoría?')">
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