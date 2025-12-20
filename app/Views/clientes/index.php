<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | GP-Factura.Pro</title>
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
                <h1 class="page-title">Gestión de Clientes</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Administra tu base de datos de clientes</p>
            </div>
            <div style="margin-left: auto;">
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'constraint_violation'): ?>
            <div class="alert alert-danger">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Error:</strong> No se puede eliminar este cliente
                porque tiene facturas asociadas.
            </div>
        <?php endif; ?>

        <div class="section-card" style="margin-bottom: 20px;">
            <div
                style="display: flex; gap: 10px; align-items: center; background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e3e6ea;">
                <form action="<?= BASE_URL ?>/clientes" method="get"
                    style="display: flex; gap: 10px; flex: 1; align-items: center;">
                    <div style="position: relative; flex: 1; max-width: 400px;">
                        <i class="fa-solid fa-magnifying-glass"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="q" placeholder="Buscar por Documento..."
                            value="<?= htmlspecialchars($q ?? '') ?>"
                            style="width: 100%; padding: 10px 10px 10px 35px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; transition: all 0.2s;">
                    </div>
                    <button type="submit" class="btn btn-outline" style="padding: 10px 15px;">Buscar</button>

                    <?php if (!empty($q)): ?>
                        <a href="<?= BASE_URL ?>/clientes" class="btn btn-outline" style="color: var(--text-muted);">
                            <i class="fa-solid fa-times"></i> Limpiar
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="split-layout">

            <!-- FORMULARIO CREAR -->
            <?php if (tiene_permiso('Clientes', 'editar')): ?>
                <div>
                    <div class="section-card">
                        <h3 class="section-title"><i class="fa-solid fa-user-plus"></i> Nuevo Cliente</h3>
                        <form method="post" action="<?= BASE_URL ?>/clientes/guardar">

                            <div class="form-group">
                                <label>Usuario Asociado (Opcional)</label>
                                <select name="id_usuario">
                                    <option value="">-- Ninguno --</option>
                                    <?php foreach ($usuarios as $u): ?>
                                        <option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nombre_usuario']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Nombre Completo</label>
                                <input type="text" name="nombre_cliente" placeholder="Ej. Juan Pérez" required>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group">
                                    <label>Tipo Doc.</label>
                                    <select name="tipo_doc">
                                        <option value="CC">CC</option>
                                        <option value="NIT">NIT</option>
                                        <option value="CE">CE</option>
                                        <option value="TI">TI</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Número Doc.</label>
                                    <input type="text" name="numero_doc" placeholder="Número">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Dirección</label>
                                <input type="text" name="direccion" placeholder="Dirección física">
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group">
                                    <label>Teléfono</label>
                                    <input type="text" name="telefono" placeholder="Teléfono">
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" placeholder="correo@ejemplo.com">
                                </div>
                            </div>

                            <button class="btn btn-primary" style="width: 100%;" type="submit">
                                <i class="fa-solid fa-save"></i> Guardar Cliente
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- LISTADO -->
            <div>
                <div class="section-card">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Documento</th>
                                    <th>Contacto</th>
                                    <th style="text-align: right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($clientes)): ?>
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: center; padding: 20px; color: var(--text-muted);">
                                            No hay clientes registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($clientes as $c): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight: 500;"><?= htmlspecialchars($c['nombre_cliente']) ?>
                                                </div>
                                                <?php if ($c['nombre_usuario']): ?>
                                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><i
                                                            class="fa-solid fa-user-tag"></i>
                                                        <?= htmlspecialchars($c['nombre_usuario']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge"
                                                    style="background: #f0f2f5; color: #5d6778; border: 1px solid #e3e6ea;">
                                                    <?= htmlspecialchars($c['tipo_doc']) ?>
                                                </span>
                                                <?= htmlspecialchars($c['numero_doc']) ?>
                                            </td>
                                            <td style="font-size: 0.9rem;">
                                                <?php if ($c['email']): ?>
                                                    <div><i class="fa-regular fa-envelope"
                                                            style="width: 16px; color: var(--text-muted);"></i>
                                                        <?= htmlspecialchars($c['email']) ?></div>
                                                <?php endif; ?>
                                                <?php if ($c['telefono']): ?>
                                                    <div><i class="fa-solid fa-phone"
                                                            style="width: 16px; color: var(--text-muted);"></i>
                                                        <?= htmlspecialchars($c['telefono']) ?></div>
                                                <?php endif; ?>
                                                <?php if ($c['direccion']): ?>
                                                    <div><i class="fa-solid fa-location-dot"
                                                            style="width: 16px; color: var(--text-muted);"></i>
                                                        <?= htmlspecialchars($c['direccion']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <?php if (tiene_permiso('Clientes', 'editar')): ?>
                                                    <a class="btn btn-outline" style="padding: 4px 8px; font-size: 0.85rem;"
                                                        href="<?= BASE_URL ?>/clientes/editar?id=<?= $c['id_cliente'] ?>">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <?php if (tiene_permiso('Clientes', 'eliminar')): ?>
                                                    <a class="btn btn-outline"
                                                        style="padding: 4px 8px; font-size: 0.85rem; color: var(--danger-color); border-color: var(--danger-color);"
                                                        href="<?= BASE_URL ?>/clientes/eliminar?id=<?= $c['id_cliente'] ?>"
                                                        onclick="return confirm('¿Eliminar cliente?')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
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