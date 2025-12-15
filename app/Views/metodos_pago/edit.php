<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Método | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-credit-card"></i> Editar Método</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="<?= BASE_URL ?>/metodos-pago/actualizar?id=<?= $metodo['id_metodo'] ?>">
                    <label>Nombre Método</label>
                    <input name="nombre_metodo" value="<?= htmlspecialchars($metodo['nombre_metodo']) ?>" required>
                    <button class="btn" type="submit">Actualizar</button>
                    <a href="<?= BASE_URL ?>/metodos-pago" class="btn btn-danger">Cancelar</a>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>