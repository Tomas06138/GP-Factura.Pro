<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoría | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Categoría</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Renombra la categoría seleccionada</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/categorias" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 600px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/categorias/actualizar?id=<?= $categoria['id_categoria'] ?>">

                    <div class="form-group">
                        <label>Nombre de la Categoría</label>
                        <input type="text" name="nombre_categoria"
                            value="<?= htmlspecialchars($categoria['nombre_categoria']) ?>" required>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Categoría
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>

</html>