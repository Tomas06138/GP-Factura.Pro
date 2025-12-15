<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Empresa | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fas fa-building"></i> Editar Empresa</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="<?= BASE_URL ?>/empresas/actualizar?id=<?= $empresa['id_empresa'] ?>">
                    <label>NIT</label>
                    <input name="nit" value="<?= htmlspecialchars($empresa['nit']) ?>" required>

                    <label>Razón Social</label>
                    <input name="razon_social" value="<?= htmlspecialchars($empresa['razon_social']) ?>" required>

                    <label>Dirección</label>
                    <input name="direccion" value="<?= htmlspecialchars($empresa['direccion']) ?>">

                    <label>Teléfono</label>
                    <input name="telefono" value="<?= htmlspecialchars($empresa['telefono']) ?>">

                    <label>Email</label>
                    <input name="email" type="email" value="<?= htmlspecialchars($empresa['email']) ?>">

                    <button class="btn" type="submit">Actualizar</button>
                    <a href="<?= BASE_URL ?>/empresas" class="btn btn-danger">Cancelar</a>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>