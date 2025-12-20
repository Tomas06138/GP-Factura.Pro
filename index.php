<?php

date_default_timezone_set('America/Bogota');

session_start();

$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$scriptName = str_replace('\\', '/', $scriptName);
$baseUrl = ($scriptName === '/') ? '' : $scriptName;
define('BASE_URL', $baseUrl);

require_once __DIR__ . '/app/Core/config.php';

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UsuarioController;
use App\Controllers\ClienteController;
use App\Controllers\ProductoController;
use App\Controllers\FacturaController;
use App\Controllers\EmpresaController;
use App\Controllers\CategoriaController;
use App\Controllers\MetodoPagoController;
use App\Controllers\PermisoController;
use App\Controllers\ResolucionController;
use App\Controllers\PagoController;
use App\Controllers\ClienteViewController;
use App\Controllers\ReporteController;

$router = new Router();

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/crear-usuario', [AuthController::class, 'showCrearUsuario']);
$router->post('/crear-usuario', [AuthController::class, 'crearUsuario']);
$router->get('/olvido-contrasena', [AuthController::class, 'showOlvidoContrasena']);
$router->post('/olvido-contrasena', [AuthController::class, 'olvidoContrasena']);
$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'resetPassword']);

// Google Auth Routes
$router->get('/auth/google', [AuthController::class, 'googleLogin']);
$router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);

// Magic Link/Code Routes
$router->post('/auth/send-code', [AuthController::class, 'sendLoginCode']);
$router->post('/auth/verify-code', [AuthController::class, 'verifyLoginCode']);

$router->get('/', [DashboardController::class, 'index']);
$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/usuarios', [UsuarioController::class, 'index']);
$router->get('/usuarios/crear', [UsuarioController::class, 'create']);
$router->post('/usuarios/guardar', [UsuarioController::class, 'store']);
$router->get('/usuarios/editar', [UsuarioController::class, 'edit']);
$router->post('/usuarios/actualizar', [UsuarioController::class, 'update']);
$router->get('/usuarios/eliminar', [UsuarioController::class, 'delete']);

$router->get('/clientes', [ClienteController::class, 'index']);
$router->get('/clientes/crear', [ClienteController::class, 'create']);
$router->post('/clientes/guardar', [ClienteController::class, 'store']);
$router->get('/clientes/editar', [ClienteController::class, 'edit']);
$router->post('/clientes/actualizar', [ClienteController::class, 'update']);
$router->get('/clientes/eliminar', [ClienteController::class, 'delete']);

$router->get('/productos', [ProductoController::class, 'index']);
$router->get('/productos/crear', [ProductoController::class, 'create']);
$router->post('/productos/guardar', [ProductoController::class, 'store']);
$router->get('/productos/editar', [ProductoController::class, 'edit']);
$router->post('/productos/actualizar', [ProductoController::class, 'update']);
$router->get('/productos/eliminar', [ProductoController::class, 'delete']);

$router->get('/facturas', [FacturaController::class, 'index']);
$router->get('/facturas/crear', [FacturaController::class, 'create']);
$router->post('/facturas/guardar', [FacturaController::class, 'store']);
$router->post('/facturas/preview', [FacturaController::class, 'preview']);
$router->get('/facturas/ver', [FacturaController::class, 'show']);
$router->get('/facturas/editar', [FacturaController::class, 'edit']);
$router->post('/facturas/actualizar', [FacturaController::class, 'update']);
$router->get('/facturas/eliminar', [FacturaController::class, 'delete']);
$router->get('/facturas/pdf', [FacturaController::class, 'generatePDF']);
$router->get('/facturas/external', [FacturaController::class, 'external']);
$router->get('/facturas/cardif', [FacturaController::class, 'cardif']);

$router->get('/empresas', [EmpresaController::class, 'index']);
$router->get('/empresas/crear', [EmpresaController::class, 'create']);
$router->post('/empresas/guardar', [EmpresaController::class, 'store']);
$router->get('/empresas/editar', [EmpresaController::class, 'edit']);
$router->post('/empresas/actualizar', [EmpresaController::class, 'update']);
$router->get('/empresas/eliminar', [EmpresaController::class, 'delete']);

$router->get('/categorias', [CategoriaController::class, 'index']);
$router->get('/categorias/crear', [CategoriaController::class, 'create']);
$router->post('/categorias/guardar', [CategoriaController::class, 'store']);
$router->get('/categorias/editar', [CategoriaController::class, 'edit']);
$router->post('/categorias/actualizar', [CategoriaController::class, 'update']);
$router->get('/categorias/eliminar', [CategoriaController::class, 'delete']);

$router->get('/metodos-pago', [MetodoPagoController::class, 'index']);
$router->get('/metodos-pago/crear', [MetodoPagoController::class, 'create']);
$router->post('/metodos-pago/guardar', [MetodoPagoController::class, 'store']);
$router->get('/metodos-pago/editar', [MetodoPagoController::class, 'edit']);
$router->post('/metodos-pago/actualizar', [MetodoPagoController::class, 'update']);
$router->get('/metodos-pago/eliminar', [MetodoPagoController::class, 'delete']);

$router->get('/pagos', [PagoController::class, 'index']);
$router->get('/pagos/crear', [PagoController::class, 'create']);
$router->post('/pagos/guardar', [PagoController::class, 'store']);
$router->get('/pagos/editar', [PagoController::class, 'edit']);
$router->post('/pagos/actualizar', [PagoController::class, 'update']);
$router->get('/pagos/eliminar', [PagoController::class, 'delete']);

$router->get('/reportes/metodos', [ReporteController::class, 'metodos']);

$router->get('/resolucion', [ResolucionController::class, 'index']);
$router->post('/resolucion/guardar', [ResolucionController::class, 'store']);
$router->get('/api/dian/check', [ResolucionController::class, 'checkConnection']);

$router->get('/permisos', [PermisoController::class, 'index']);
$router->get('/permisos/crear', [PermisoController::class, 'create']);
$router->post('/permisos/guardar', [PermisoController::class, 'guardar']);
$router->get('/permisos/editar', [PermisoController::class, 'edit']);
$router->post('/permisos/actualizar', [PermisoController::class, 'update']);
$router->post('/permisos/eliminar', [PermisoController::class, 'delete']);

$router->get('/cliente/facturas', [ClienteViewController::class, 'facturas']);

$router->get('/estadisticas', [ReporteController::class, 'metodos']);
$router->get('/reporte/detalle_metodo', [ReporteController::class, 'detalle_metodo']);
$router->get('/reporte/users', [ReporteController::class, 'get_users']);
$router->get('/reporte/pdf', [ReporteController::class, 'reporte_pdf']);

// Activity Log Routes (Superadmin)
$router->get('/actividad', [App\Controllers\ActivityLogController::class, 'index']);
$router->post('/actividad/settings', [App\Controllers\ActivityLogController::class, 'updateSettings']);
$router->get('/api/notifications', [App\Controllers\ActivityLogController::class, 'getNotifications']);
$router->get('/api/notifications/mark-read', [App\Controllers\ActivityLogController::class, 'markRead']);

// User Profile Routes
$router->post('/perfil/update-avatar', [App\Controllers\PerfilController::class, 'updateAvatar']);

$router->resolve();
