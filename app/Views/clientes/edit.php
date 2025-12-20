<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Editar Cliente</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Actualiza la información del cliente</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/clientes" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">
            <div class="section-card">
                <form method="post" action="<?= BASE_URL ?>/clientes/actualizar">
                    <input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Nombre del Cliente</label>
                            <input type="text" name="nombre_cliente"
                                value="<?= htmlspecialchars($cliente['nombre_cliente']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Tipo Documento</label>
                            <select name="tipo_doc">
                                <option value="CC" <?= $cliente['tipo_doc'] == 'CC' ? 'selected' : '' ?>>Cédula de
                                    Ciudadanía</option>
                                <option value="NIT" <?= $cliente['tipo_doc'] == 'NIT' ? 'selected' : '' ?>>NIT</option>
                                <option value="TI" <?= $cliente['tipo_doc'] == 'TI' ? 'selected' : '' ?>>Tarjeta de
                                    Identidad</option>
                                <option value="CE" <?= $cliente['tipo_doc'] == 'CE' ? 'selected' : '' ?>>Cédula de
                                    Extranjería</option>
                                <option value="PAS" <?= $cliente['tipo_doc'] == 'PAS' ? 'selected' : '' ?>>Pasaporte
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Número Documento</label>
                            <input type="text" name="numero_doc"
                                value="<?= htmlspecialchars($cliente['numero_doc']) ?>">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Dirección</label>
                            <input type="text" name="direccion" value="<?= htmlspecialchars($cliente['direccion']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" value="<?= htmlspecialchars($cliente['telefono']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Usuario Asociado (Opcional)</label>
                            <select name="id_usuario">
                                <option value="">-- Ninguno --</option>
                                <?php foreach ($usuarios as $u): ?>
                                    <option value="<?= $u['id_usuario'] ?>" <?= ($u['id_usuario'] == $cliente['id_usuario']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($u['nombre_usuario']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small style="color: var(--text-muted);">Asocia este cliente a un usuario del sistema si
                                requiere acceso.</small>
                        </div>

                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Actualizar Cliente
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</body>

</html>