<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Categoría | GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-tags"></i> Editar Categoría</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">
                <form method="post" action="<?= BASE_URL ?>/categorias/actualizar?id=<?= $categoria['id_categoria'] ?>">
                    <label>Nombre Categoría</label>
                    <input name="nombre_categoria" value="<?= htmlspecialchars($categoria['nombre_categoria']) ?>"
                        required>
                    <button class="btn" type="submit">Actualizar</button>
                    <a href="/GP-Factura.Pro/categorias" class="btn btn-danger">Cancelar</a>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>