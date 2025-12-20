<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Método | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Método de Pago</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Modifica el nombre del método de pago</p>
            </div>
            <div>
                <a href="<?= BASE_URL ?>/metodos-pago" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>

        <div style="max-width: 600px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/metodos-pago/actualizar?id=<?= $metodo['id_metodo'] ?>">

                    <div class="form-group">
                        <label>Nombre del Método</label>
                        <input type="text" name="nombre_metodo"
                            value="<?= htmlspecialchars($metodo['nombre_metodo']) ?>" required>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Método
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</body>

</html>