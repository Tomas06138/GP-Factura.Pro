<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Permiso | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <header>
            <h1><i class="fa-solid fa-lock"></i> Editar Permiso</h1>
            <div style="height: 80px;"></div>
        </header>

        <div class="container">
            <div class="card">

                <form action="<?= BASE_URL ?>/permisos/actualizar?id=<?= $permiso['id_permiso'] ?>" method="POST">
                    <label>Usuario:</label>
                    <select name="id_usuario" required>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?= $usuario['id_usuario'] ?>" <?= $usuario['id_usuario'] == $permiso['id_usuario'] ? 'selected' : '' ?>>
                                <?= $usuario['nombre_usuario'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>

                    <label>Módulo:</label>
                    <select name="modulo" required>
                        <?php foreach ($modulos as $modulo): ?>
                            <option value="<?= $modulo ?>" <?= $modulo == $permiso['modulo'] ? 'selected' : '' ?>>
                                <?= ucfirst($modulo) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>

                    <label>Acción:</label>
                    <select name="accion" required>
                        <option value="ver" <?= $permiso['accion'] == 'ver' ? 'selected' : '' ?>>Ver</option>
                        <option value="crear" <?= $permiso['accion'] == 'crear' ? 'selected' : '' ?>>Crear</option>
                        <option value="editar" <?= $permiso['accion'] == 'editar' ? 'selected' : '' ?>>Editar</option>
                        <option value="eliminar" <?= $permiso['accion'] == 'eliminar' ? 'selected' : '' ?>>Eliminar
                        </option>
                    </select>
                    <br><br>

                    <label>Permitido:</label>
                    <select name="permitido" required>
                        <option value="1" <?= $permiso['permitido'] == 1 ? 'selected' : '' ?>>Sí</option>
                        <option value="0" <?= $permiso['permitido'] == 0 ? 'selected' : '' ?>>No</option>
                    </select>
                    <br><br>

                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-save"></i> Actualizar</button>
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