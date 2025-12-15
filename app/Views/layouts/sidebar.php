<?php
require_once __DIR__ . '/../../Core/auth.php';

if (!function_exists('isActive')) {
    function isActive($paths)
    {
        $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
        $paths = is_array($paths) ? $paths : [$paths];

        foreach ($paths as $path) {
            if (stripos($currentUri, $path) !== false) {
                return 'class="active"';
            }
        }
        return '';
    }
}
?>
<div class="sidebar">
    <h2>GP-Factura.Pro</h2>
    <a href="<?= BASE_URL ?>/"><i class="fa-solid fa-house"></i> Inicio</a>

    <?php if (tiene_permiso('facturas', 'ver')): ?>
        <a <?= isActive(['/facturas', '/factura']) ?> href="<?= BASE_URL ?>/facturas"><i class="fa-solid fa-file-invoice"></i> Facturas</a>
    <?php endif; ?>

    <?php if (tiene_permiso('empresas', 'ver')): ?>
        <a <?= isActive(['/empresas', '/empresa']) ?> href="<?= BASE_URL ?>/empresas"><i class="fas fa-building"></i> Empresas</a>
    <?php endif; ?>

    <?php if (tiene_permiso('productos', 'ver')): ?>
        <a <?= isActive(['/productos', '/producto']) ?> href="<?= BASE_URL ?>/productos"><i class="fas fa-shopping-cart"></i> Productos</a>
    <?php endif; ?>

    <?php if (tiene_permiso('usuarios', 'ver')): ?>
        <a <?= isActive(['/usuarios', '/usuario']) ?> href="<?= BASE_URL ?>/usuarios"><i class="fa-solid fa-user"></i> Usuarios</a>
    <?php endif; ?>

    <?php if (tiene_permiso('pagos', 'ver')): ?>
        <a <?= isActive(['/pagos', '/pago']) ?> href="<?= BASE_URL ?>/pagos"><i class="fa-solid fa-bag-shopping"></i> Pagos</a>
    <?php endif; ?>

    <?php if (tiene_permiso('resolucion', 'ver')): ?>
        <a <?= isActive('/resolucion') ?> href="<?= BASE_URL ?>/resolucion"><i class="fa-solid fa-file-lines"></i> Resolución
            DIAN</a>
    <?php endif; ?>

    <?php if (tiene_permiso('clientes', 'ver')): ?>
        <a <?= isActive(['/clientes', '/cliente']) ?> href="<?= BASE_URL ?>/clientes"><i class="fa-solid fa-users"></i> Clientes</a>
    <?php endif; ?>

    <?php if (tiene_permiso('metodos_pago', 'ver')): ?>
        <a <?= isActive(['/metodos-pago', '/metodos_pago']) ?> href="<?= BASE_URL ?>/metodos-pago">
            <i class="fa-solid fa-credit-card"></i> Métodos de pago
        </a>
    <?php endif; ?>

    <?php if (tiene_permiso('categorias', 'ver')): ?>
        <a <?= isActive(['/categorias', '/categoria']) ?> href="<?= BASE_URL ?>/categorias">
            <i class="fa-solid fa-tags"></i> Categorías
        </a>
    <?php endif; ?>

    <?php if (!empty($_SESSION['is_superadmin']) && $_SESSION['is_superadmin'] == 1): ?>
        <a <?= isActive(['/permisos', '/permiso']) ?> href="<?= BASE_URL ?>/permisos"><i class="fa-solid fa-lock"></i> Permisos</a>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/logout">
        <button class="logout">Cerrar sesión</button>
    </form>
</div>