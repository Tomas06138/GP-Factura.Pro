<?php
require_once __DIR__ . '/../../Core/auth.php';

if (!function_exists('isActive')) {
    function isActive($paths)
    {
        $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
        $paths = is_array($paths) ? $paths : [$paths];
        foreach ($paths as $path) {
            if ($path === '/' && $currentUri === '/')
                return 'class="active"';
            if ($path !== '/' && stripos($currentUri, $path) !== false)
                return 'class="active"';
        }
        return '';
    }
}
?>
<div class="sidebar">
    <div class="sidebar-header">
        <img src="<?= BASE_URL ?>/public/assets/img/logo.jpg" alt="GP-Factura" class="sidebar-logo">
    </div>

    <div class="sidebar-menu">
        <a <?= isActive('/') ?> href="<?= BASE_URL ?>/"><i class="fa-solid fa-house"></i> Panel Principal</a>

        <!-- VENTAS -->
        <div class="menu-category">Ventas</div>
        <?php if (tiene_permiso('facturas', 'ver')): ?>
            <a <?= isActive(['/facturas', '/factura']) ?> href="<?= BASE_URL ?>/facturas"><i
                    class="fa-solid fa-file-invoice"></i> Facturas</a>
        <?php endif; ?>
        <?php if (tiene_permiso('pagos', 'ver')): ?>
            <a <?= isActive(['/pagos', '/pago']) ?> href="<?= BASE_URL ?>/pagos"><i class="fa-solid fa-money-bill-wave"></i>
                Pagos</a>
        <?php endif; ?>

        <!-- CATÁLOGOS -->
        <div class="menu-category">Catálogos</div>
        <?php if (tiene_permiso('clientes', 'ver')): ?>
            <a <?= isActive(['/clientes', '/cliente']) ?> href="<?= BASE_URL ?>/clientes"><i class="fa-solid fa-users"></i>
                Clientes</a>
        <?php endif; ?>
        <?php if (tiene_permiso('productos', 'ver')): ?>
            <a <?= isActive(['/productos', '/producto']) ?> href="<?= BASE_URL ?>/productos"><i
                    class="fa-solid fa-box-open"></i> Productos</a>
        <?php endif; ?>
        <?php if (tiene_permiso('categorias', 'ver')): ?>
            <a <?= isActive(['/categorias', '/categoria']) ?> href="<?= BASE_URL ?>/categorias"><i
                    class="fa-solid fa-tags"></i> Categorías</a>
        <?php endif; ?>
        <?php if (tiene_permiso('empresas', 'ver')): ?>
            <a <?= isActive(['/empresas', '/empresa']) ?> href="<?= BASE_URL ?>/empresas"><i
                    class="fa-solid fa-building"></i> Empresas</a>
        <?php endif; ?>

        <!-- REPORTES -->
        <div class="menu-category">Reportes</div>
        <a <?= isActive('/estadisticas') ?> href="<?= BASE_URL ?>/estadisticas">
            <i class="fa-solid fa-chart-line"></i> Estadísticas
        </a>

        <!-- CONFIGURACIÓN -->
        <div class="menu-category">Configuración</div>
        <?php if (tiene_permiso('usuarios', 'ver')): ?>
            <a <?= isActive(['/usuarios', '/usuario']) ?> href="<?= BASE_URL ?>/usuarios"><i
                    class="fa-solid fa-user-gear"></i> Usuarios</a>
        <?php endif; ?>
        <?php if (tiene_permiso('resolucion', 'ver')): ?>
            <a <?= isActive('/resolucion') ?> href="<?= BASE_URL ?>/resolucion"><i class="fa-solid fa-file-contract"></i>
                Resolución DIAN</a>
        <?php endif; ?>

        <?php if (!empty($_SESSION['is_superadmin']) && $_SESSION['is_superadmin'] == 1): ?>
            <a <?= isActive(['/permisos', '/permiso']) ?> href="<?= BASE_URL ?>/permisos"><i
                    class="fa-solid fa-shield-halved"></i> Permisos</a>

            <!-- SUPERADMIN NOTIFICATIONS -->
            <a <?= isActive(['/actividad']) ?> href="<?= BASE_URL ?>/actividad" class="notification-link">
                <i class="fa-solid fa-bell"></i>
                Log de Actividad
                <span id="notif-badge" class="badge-count" style="display:none;">0</span>
            </a>
        <?php endif; ?>
    </div>

    <div style="padding: 16px; border-top: 1px solid var(--border-color);">

        <form method="post" action="<?= BASE_URL ?>/logout">
            <button class="btn btn-outline"
                style="width: 100%; border-color: transparent; color: var(--danger-color); justify-content: flex-start;">
                <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
            </button>
        </form>
    </div>
</div>

<style>
    .badge-count {
        background: #ff4d4f;
        color: white;
        font-size: 0.7rem;
        padding: 2px 6px;
        border-radius: 10px;
        margin-left: auto;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        <?php if (!empty($_SESSION['is_superadmin']) && $_SESSION['is_superadmin'] == 1): ?>
            fetch('<?= BASE_URL ?>/api/notifications')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notif-badge');
                    if (data.count > 0) {
                        badge.textContent = data.count > 99 ? '99+' : data.count;
                        badge.style.display = 'inline-block';
                    }
                });
        <?php endif; ?>
    });
</script>