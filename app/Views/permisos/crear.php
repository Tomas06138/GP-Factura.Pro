<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Permiso | GP-Factura.Pro</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/modern_saas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-header">
            <div>
                <h1 class="page-title">Crear Permiso</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Asigna permisos específicos a un usuario</p>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= BASE_URL ?>/permisos" class="btn btn-outline">
                    <i class="fa-solid fa-arrow-left"></i> Volver
                </a>
                <?php include __DIR__ . '/../layouts/user_menu.php'; ?>
            </div>
        </div>

        <div style="max-width: 600px; margin: 0 auto;">
            <div class="section-card">
                <form action="<?= BASE_URL ?>/permisos/guardar" method="POST">

                    <div class="form-group">
                        <label>Usuario</label>
                        <select name="id_usuario" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?= $usuario['id_usuario'] ?>">
                                    <?= htmlspecialchars($usuario['nombre_usuario']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Módulos</label>
                        <div style="margin-bottom: 10px;">
                            <label
                                style="display: inline-flex; align-items: center; cursor: pointer; font-weight: 600;">
                                <input type="checkbox" id="selectAllModulos" style="margin-right: 8px;"> Seleccionar
                                Todos
                            </label>
                        </div>
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; max-height: 200px; overflow-y: auto; border: 1px solid #eee; padding: 10px; border-radius: 8px;">
                            <?php foreach ($modulos as $modulo): ?>
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="checkbox" name="modulo[]" value="<?= $modulo ?>" class="modulo-checkbox"
                                        style="margin-right: 8px;">
                                    <?= ucfirst($modulo) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Acciones</label>
                        <div style="margin-bottom: 10px;">
                            <label
                                style="display: inline-flex; align-items: center; cursor: pointer; font-weight: 600;">
                                <input type="checkbox" id="selectAllAcciones" style="margin-right: 8px;"> Seleccionar
                                Todas
                            </label>
                        </div>
                        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="accion[]" value="ver" class="accion-checkbox"
                                    style="margin-right: 8px;"> Ver
                            </label>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="accion[]" value="crear" class="accion-checkbox"
                                    style="margin-right: 8px;"> Crear
                            </label>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="accion[]" value="editar" class="accion-checkbox"
                                    style="margin-right: 8px;"> Editar
                            </label>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="accion[]" value="eliminar" class="accion-checkbox"
                                    style="margin-right: 8px;"> Eliminar
                            </label>
                        </div>
                    </div>

                    <script>
                        document.getElementById('selectAllModulos').addEventListener('change', function () {
                            const checkboxes = document.querySelectorAll('.modulo-checkbox');
                            checkboxes.forEach(cb => cb.checked = this.checked);
                        });

                        document.getElementById('selectAllAcciones').addEventListener('change', function () {
                            const checkboxes = document.querySelectorAll('.accion-checkbox');
                            checkboxes.forEach(cb => cb.checked = this.checked);
                        });
                    </script>

                    <div class="form-group">
                        <label>Permitido</label>
                        <select name="permitido" required>
                            <option value="1">Sí (Permitir)</option>
                            <option value="0">No (Denegar)</option>
                        </select>
                    </div>

                    <div style="margin-top: 25px; text-align: right;">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i> Guardar Permiso
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</body>

</html>