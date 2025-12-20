<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empresa | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Empresa</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Modifica los datos de la empresa</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/empresas" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/empresas/actualizar?id=<?= $empresa['id_empresa'] ?>">

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>NIT / Identificación</label>
                            <input type="text" name="nit" value="<?= htmlspecialchars($empresa['nit']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Razón Social</label>
                            <input type="text" name="razon_social"
                                value="<?= htmlspecialchars($empresa['razon_social']) ?>" required>
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Dirección</label>
                            <input type="text" name="direccion" value="<?= htmlspecialchars($empresa['direccion']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" value="<?= htmlspecialchars($empresa['telefono']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($empresa['email']) ?>">
                        </div>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Empresa
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</body>

</html>