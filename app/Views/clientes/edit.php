<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Cliente | GP-Factura.Pro</title>
    <link rel="stylesheet" href="/GP-Factura.Pro/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-users"></i> Editar Cliente</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container card form-box">
            <form method="post" action="/GP-Factura.Pro/clientes/actualizar">
                <input type="hidden" name="id_cliente" value="<?= $cliente['id_cliente'] ?>">

                <label>Usuario (opcional)</label>
                <select name="id_usuario">
                    <option value="">-- Ninguno --</option>
                    <?php foreach ($usuarios as $u): ?>
                        <option value="<?= $u['id_usuario'] ?>" <?= ($u['id_usuario'] == $cliente['id_usuario']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['nombre_usuario']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Nombre Cliente</label>
                <input name="nombre_cliente" value="<?= htmlspecialchars($cliente['nombre_cliente']) ?>" required>

                <label>Tipo Documento</label>
                <input name="tipo_doc" value="<?= htmlspecialchars($cliente['tipo_doc']) ?>">

                <label>Número Documento</label>
                <input name="numero_doc" value="<?= htmlspecialchars($cliente['numero_doc']) ?>">

                <label>Dirección</label>
                <input name="direccion" value="<?= htmlspecialchars($cliente['direccion']) ?>">

                <label>Teléfono</label>
                <input name="telefono" value="<?= htmlspecialchars($cliente['telefono']) ?>">

                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>">

                <button class="btn save" type="submit">Actualizar</button>
                <a href="/GP-Factura.Pro/clientes" class="btn">Cancelar</a>
            </form>
        </div>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>
</body>

</html>