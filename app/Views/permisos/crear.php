<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Crear Permiso | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-lock"></i> Crear Permiso</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">

                <form action="<?= BASE_URL ?>/permisos/guardar" method="POST">
                    <label>Usuario:</label>
                    <select name="id_usuario" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?= $usuario['id_usuario'] ?>"><?= $usuario['nombre_usuario'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>

                    <label>Módulo:</label>
                    <select name="modulo" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($modulos as $modulo): ?>
                            <option value="<?= $modulo ?>"><?= ucfirst($modulo) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>

                    <label>Acción:</label>
                    <select name="accion" required>
                        <option value="ver">Ver</option>
                        <option value="crear">Crear</option>
                        <option value="editar">Editar</option>
                        <option value="eliminar">Eliminar</option>
                    </select>
                    <br><br>

                    <label>Permitido:</label>
                    <select name="permitido" required>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                    <br><br>

                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-save"></i> Guardar</button>
                    <a href="<?= BASE_URL ?>/permisos" class="btn btn-secondary">Cancelar</a>
                </form>

            </div>
        </div>

        <footer>
            © <?= date('Y') ?> - Sistema de Facturación Electrónica | Equipo de desarrollo de GP-Factura.Pro
        </footer>
    </div>

</body>

</html>