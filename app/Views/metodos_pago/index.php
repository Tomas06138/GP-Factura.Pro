<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Métodos de Pago | GP-Factura.Pro</title>
    <!-- BASE_URL: <?= BASE_URL ?> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-credit-card"></i> Métodos de Pago</h1>
            <div style="height: 80px;"></div>
        </header>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger"
                style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                <strong>Error:</strong> No se puede eliminar este método de pago porque tiene pagos asociados.
            </div>
        <?php endif; ?>

        <div class="container two-col">
            <div class="card">
                <h3>Agregar Método</h3>
                <form method="post" action="<?= BASE_URL ?>/metodos-pago/guardar">
                    <label>Nombre del Método</label>
                    <input name="nombre_metodo" placeholder="Ej: Efectivo, Tarjeta, Transferencia" required>
                    <button class="btn save" type="submit">Guardar</button>
                </form>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($metodos as $m): ?>
                        <tr>
                            <td><?= $m['id_metodo'] ?></td>
                            <td><?= htmlspecialchars($m['nombre_metodo']) ?></td>
                            <td>
                                <a class="btn edit" href="<?= BASE_URL ?>/metodos-pago/editar?id=<?= $m['id_metodo'] ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a class="btn delete" href="<?= BASE_URL ?>/metodos-pago/eliminar?id=<?= $m['id_metodo'] ?>"
                                    onclick="return confirm('¿Eliminar método?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>