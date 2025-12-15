<?php

namespace App\Core;

/**
 * Helper class for permission checks
 */
class Permission
{
    /**
     * Check if current user is superadmin
     */
    public static function isSuperAdmin()
    {
        return !empty($_SESSION['is_superadmin']) && $_SESSION['is_superadmin'] == 1;
    }

    /**
     * Check if user has specific permission
     * Superadmin always has all permissions
     */
    public static function has($modulo, $accion = 'ver')
    {
        // Superadmin has all permissions
        if (self::isSuperAdmin()) {
            return true;
        }

        // Use existing tiene_permiso function from auth.php
        if (function_exists('tiene_permiso')) {
            return tiene_permiso($modulo, $accion);
        }

        return false;
    }

    /**
     * Require specific permission or block access
     */
    public static function require($modulo, $accion = 'ver')
    {
        if (!self::has($modulo, $accion)) {
            self::deny();
        }
    }

    /**
     * Require superadmin or block access
     */
    public static function requireSuperAdmin()
    {
        if (!self::isSuperAdmin()) {
            self::deny();
        }
    }

    /**
     * Deny access and show error message
     */
    private static function deny()
    {
        $home = rtrim(BASE_URL, '/');
        echo '
        <div class="main-content" style="text-align:center; margin-top:50px;">
            <h2>❌ No tiene permisos para acceder a este módulo.</h2>
            <p>Si cree que es un error, contacte al administrador.</p>
            <a href="' . $home . '/" class="btn">⬅ Volver al inicio</a>
        </div>';
        exit;
    }
}
