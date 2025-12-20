<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresas | GP-Factura.Pro</title>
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
                <h1 class="page-title">Gestión de Empresas</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Configura las empresas emisoras</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar esta empresa
                porque tiene registros asociados.
            </div>
        <?php endif; ?>

        <div class="section-card" style="margin-bottom: 20px;">
            <div
                style="display: flex; gap: 10px; align-items: center; background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e3e6ea;">
                <form action="<?= BASE_URL ?>/empresas" method="get"
                    style="display: flex; gap: 10px; flex: 1; align-items: center;">
                    <div style="position: relative; flex: 1; max-width: 400px;">
                        <i class="fa-solid fa-magnifying-glass"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="q" placeholder="Buscar por NIT..."
                            value="<?= htmlspecialchars($q ?? '') ?>"
                            style="width: 100%; padding: 10px 10px 10px 35px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; transition: all 0.2s;">
                    </div>
                    <button type="submit" class="btn btn-outline" style="padding: 10px 15px;">Buscar</button>

                    <?php if (!empty($q)): ?>
                        <a href="<?= BASE_URL ?>/empresas" class="btn btn-outline" style="color: var(--text-muted);">
                            <i class="fa-solid fa-times"></i> Limpiar
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="split-layout">

            <!-- FORMULARIO -->
            <div>
                <div class="section-card">
                    <h3 class="section-title"><i class="fa-solid fa-building"></i> Nueva Empresa</h3>
                    <form method="post" action="<?= BASE_URL ?>/empresas/guardar">

                        <div class="form-group">
                            <label>NIT / Identificación</label>
                            <input type="text" name="nit" placeholder="Ej. 900.123.456-7" required>
                        </div>

                        <div class="form-group">
                            <label>Razón Social</label>
                            <input type="text" name="razon_social" placeholder="Nombre legal de la empresa" required>
                        </div>

                        <div class="form-group">
                            <label>Dirección</label>
                            <input type="text" name="direccion" placeholder="Dirección principal">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" name="telefono" placeholder="Teléfono">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="correo@empresa.com">
                            </div>
                        </div>

                        <button class="btn btn-primary" style="width: 100%;" type="submit">
                            <i class="fa-solid fa-save"></i> Guardar Empresa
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
                                    <th>NIT</th>
                                    <th>Razón Social</th>
                                    <th>Contacto</th>
                                    <th style="text-align: right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($empresas)): ?>
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay empresas registradas.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($empresas as $e): ?>
                                        <tr>
                                            <td><span class="badge"
                                                    style="background: #f5f6f8; border: 1px solid #e3e6ea;"><?= htmlspecialchars($e['nit']) ?></span>
                                            </td>
                                            <td style="font-weight: 500;"><?= htmlspecialchars($e['razon_social']) ?></td>
                                            <td style="font-size: 0.9rem;">
                                                <?php if ($e['direccion']): ?>
                                                    <div><i class="fa-solid fa-location-dot"
                                                            style="width: 16px; color: var(--text-muted);"></i>
                                                        <?= htmlspecialchars($e['direccion']) ?></div>
                                                <?php endif; ?>
                                                <?php if ($e['email']): ?>
                                                    <div><i class="fa-solid fa-envelope"
                                                            style="width: 16px; color: var(--text-muted);"></i>
                                                        <?= htmlspecialchars($e['email']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                                    href="<?= BASE_URL ?>/empresas/editar?id=<?= $e['id_empresa'] ?>">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a class="btn btn-outline"
                                                    style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                                    href="<?= BASE_URL ?>/empresas/eliminar?id=<?= $e['id_empresa'] ?>"
                                                    onclick="return confirm('¿Eliminar empresa?')">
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