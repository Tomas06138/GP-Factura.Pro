<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métodos de Pago | GP-Factura.Pro</title>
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
                <h1 class="page-title">Métodos de Pago</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Configura las formas de pago aceptadas</p>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar este método de
                pago porque tiene pagos asociados.
            </div>
        <?php endif; ?>

        <div class="split-layout">

            <!-- FORMULARIO -->
            <div>
                <div class="section-card">
                    <h3 class="section-title"><i class="fa-solid fa-plus-circle"></i> Agregar Método</h3>
                    <form method="post" action="<?= BASE_URL ?>/metodos-pago/guardar">
                        <div class="form-group">
                            <label>Nombre del Método</label>
                            <input type="text" name="nombre_metodo" placeholder="Ej: Transferencia, Efectivo" required>
                        </div>
                        <button class="btn btn-primary" style="width: 100%;" type="submit">
                            <i class="fa-solid fa-save"></i> Guardar Método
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
                                    <th>Nombre del Método</th>
                                    <th style="text-align: right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($metodos)): ?>
                                    <tr>
                                        <td colspan="3"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay métodos de pago registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($metodos as $m): ?>
                                        <tr>
                                            <td><?= $m['id_metodo'] ?></td>
                                            <td style="font-weight: 500;"><?= htmlspecialchars($m['nombre_metodo']) ?></td>
                                            <td style="text-align: right;">
                                                <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                                    href="<?= BASE_URL ?>/metodos-pago/editar?id=<?= $m['id_metodo'] ?>">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a class="btn btn-outline"
                                                    style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                                    href="<?= BASE_URL ?>/metodos-pago/eliminar?id=<?= $m['id_metodo'] ?>"
                                                    onclick="return confirm('¿Eliminar método?')">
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