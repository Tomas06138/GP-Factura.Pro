<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resolución | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-file-lines"></i> Resolución DIAN</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container one-col">
            <div class="card">
                <h3>Configuración de Resolución</h3>

                <form method="POST" action="<?= BASE_URL ?>/resolucion/guardar">
                    <label>Número de Resolución:</label>
                    <input type="text" name="numero_resolucion" required
                        value="<?= $resolucion['numero_resolucion'] ?? '' ?>">

                    <label>Prefijo:</label>
                    <input type="text" name="prefijo" required value="<?= $resolucion['prefijo'] ?? '' ?>">

                    <label>Consecutivo Inicial:</label>
                    <input type="number" name="consecutivo_inicial" required
                        value="<?= $resolucion['consecutivo_inicial'] ?? '' ?>">

                    <label>Consecutivo Final:</label>
                    <input type="number" name="consecutivo_final" required
                        value="<?= $resolucion['consecutivo_final'] ?? '' ?>">

                    <label>Consecutivo Actual:</label>
                    <input type="number" name="consecutivo_actual" required
                        value="<?= $resolucion['consecutivo_actual'] ?? '' ?>">

                    <label>Fecha Resolución:</label>
                    <input type="date" name="fecha_resolucion" required
                        value="<?= $resolucion['fecha_resolucion'] ?? '' ?>">

                    <label>Fecha Vencimiento:</label>
                    <input type="date" name="fecha_vencimiento" required
                        value="<?= $resolucion['fecha_vencimiento'] ?? '' ?>">

                    <button class="btn" type="submit">Guardar</button>
                </form>
            </div>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>