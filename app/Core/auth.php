<?php
// ============================
// AUTH.PHP CORREGIDO PARA GP-FACTURA.PRO
// ============================

require_once __DIR__ . '/config.php';

if (!function_exists('require_login')) {

    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }

    function require_login()
    {
        if (empty($_SESSION['id_usuario']) || empty($_SESSION['rol'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    function require_admin()
    {
        $rol = strtolower(trim($_SESSION['rol'] ?? ''));
        if ($rol !== 'admin') {
            header('Location: ' . BASE_URL . '/cliente/facturas');
            exit;
        }
    }

    function require_cliente()
    {
        $rol = strtolower(trim($_SESSION['rol'] ?? ''));
        $permitidos = ['cliente', 'consultor', 'facturador'];

        if (!in_array($rol, $permitidos, true)) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    function cerrar_sesion()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"] ?? '/',
                $params["domain"] ?? '',
                $params["secure"] ?? false,
                $params["httponly"] ?? true
            );
        }

        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    function current_user_id()
    {
        return $_SESSION['user_id'] ?? null;
    }

    function current_user()
    {
        if (empty($_SESSION['id_usuario'])) {
            return null;
        }

        global $pdo;

        if (!isset($pdo) || !$pdo) {
            // Mensaje claro para desarrollo
            die("Error: Conexión PDO no encontrada.");
        }

        $stmt = $pdo->prepare("
            SELECT id_usuario, nombre_usuario, rol, is_superadmin, email
            FROM usuarios
            WHERE id_usuario = ?
        ");
        $stmt->execute([$_SESSION['id_usuario']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function cargar_permisos_en_sesion($forzar = false)
    {
        if (!$forzar && isset($_SESSION['permisos'])) {
            return;
        }

        // Usar Database class en lugar de global $pdo
        require_once __DIR__ . '/Database.php';
        $db = \App\Core\Database::getInstance()->getConnection();

        if (!isset($_SESSION['id_usuario'])) {
            $_SESSION['permisos'] = [];
            return;
        }

        $id_usuario = $_SESSION['id_usuario'];
        $rol = $_SESSION['rol'] ?? '';

        $permisos = [];

        // 1) Permisos por rol (si existe la tabla permisos_roles)
        try {
            $stmt = $db->prepare("
                SELECT m.nombre, pr.permiso_ver, pr.permiso_editar, pr.permiso_eliminar
                FROM permisos_roles pr
                JOIN modulos m ON pr.id_modulo = m.id_modulo
                WHERE pr.rol = ?
            ");
            $stmt->execute([$rol]);
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $modulo = strtolower(trim($fila['nombre'])); // Cambio: usar minúsculas
                $permisos[$modulo] = [
                    'ver' => (int) ($fila['permiso_ver'] ?? 0),
                    'editar' => (int) ($fila['permiso_editar'] ?? 0),
                    'eliminar' => (int) ($fila['permiso_eliminar'] ?? 0)
                ];
            }
        } catch (Exception $e) {
            // Si la tabla no existe o hay error, no bloquear el proceso.
        }

        // 2) Permisos individuales por usuario (sobrescribe los de rol)
        try {
            $stmt2 = $db->prepare("
                SELECT modulo, accion, permitido
                FROM permisos
                WHERE id_usuario = ?
            ");
            $stmt2->execute([$id_usuario]);
            while ($fila = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                $modulo = strtolower(trim($fila['modulo'])); // Cambio: usar minúsculas
                $accion = strtolower(trim($fila['accion']));
                $permisos[$modulo][$accion] = (int) ($fila['permitido'] ?? 0);
            }
        } catch (Exception $e) {
            // ignorar: tabla permisos posiblemente no exista aún
        }


        $_SESSION['permisos'] = $permisos;
    }

    function tiene_permiso($modulo, $accion = 'ver')
    {
        $modulo = strtolower(trim($modulo));
        $accion = strtolower(trim($accion));

        if (!empty($_SESSION['is_superadmin']) && $_SESSION['is_superadmin'] == 1) {
            return true;
        }

        // Cargar permisos (forzar lectura)
        cargar_permisos_en_sesion(true);

        return isset($_SESSION['permisos'][$modulo][$accion])
            && $_SESSION['permisos'][$modulo][$accion] == 1;
    }

    function exigir_permiso($modulo, $accion = 'ver')
    {
        if (!tiene_permiso($modulo, $accion)) {
            bloquear();
        }
    }

    function log_activity($action, $description, $module)
    {
        // Determine User ID
        $userId = $_SESSION['id_usuario'] ?? $_SESSION['user_id'] ?? null;
        if (!$userId)
            return;

        try {
            // Ensure class exists
            if (class_exists('\\App\\Models\\ActivityLog')) {
                $logModel = new \App\Models\ActivityLog();
                $logModel->create([
                    'user_id' => $userId,
                    'action' => $action,
                    'description' => $description,
                    'module' => $module
                ]);
            }
        } catch (Exception $e) {
            // Fail silently to not disrupt the app
            error_log("Failed to log activity: " . $e->getMessage());
        }
    }

    function bloquear()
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
?>