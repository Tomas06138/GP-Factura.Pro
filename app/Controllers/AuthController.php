<?php

namespace App\Controllers;

use PDO;
use PDOException;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../Core/config.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/auth.php';

class AuthController
{
    private $db;

    public function __construct()
    {
        try {
            $this->db = \App\Core\Database::getInstance()->getConnection();
        } catch (\PDOException $e) {
            die("Error crítico de conexión: " . $e->getMessage());
        }
    }

    public function showLogin()
    {
        if (!empty($_SESSION['id_usuario']) && !empty($_SESSION['rol'])) {
            $role = strtolower(trim($_SESSION['rol']));
            header($role === 'admin' ? 'Location: ' . BASE_URL . '/' : 'Location: ' . BASE_URL . '/cliente/facturas');
            exit;
        }

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = trim($_POST['usuario'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($usuario === '' || $password === '') {
                $error = "Complete todos los campos.";
            } else {
                try {
                    // Start session explicitly if not already started to ensure we capture session data
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }

                    // User requested "email as user", so we search by email
                    $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :usuario LIMIT 1");
                    $stmt->execute(['usuario' => $usuario]);
                    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$fila || !password_verify($password, $fila['password'])) {
                        $error = "Correo o contraseña incorrectos.";
                    } else {
                        \log_activity('Inicio de sesión', 'Usuario inició sesión exitosamente', 'Auth');
                        session_regenerate_id(true);

                        $_SESSION['id_usuario'] = $fila['id_usuario'];
                        $_SESSION['nombre_usuario'] = $fila['nombre_usuario'];
                        $_SESSION['rol'] = strtolower(trim($fila['rol']));
                        $_SESSION['is_superadmin'] = intval($fila['is_superadmin']);
                        $_SESSION['email'] = $fila['email']; // Add Email
                        $_SESSION['avatar'] = $fila['avatar'] ?? null; // Load Avatar

                        // Load Permissions
                        $stmt3 = $this->db->prepare("
                            SELECT id_modulo, permiso_ver, permiso_editar, permiso_eliminar
                            FROM permisos_roles
                            WHERE rol = ?
                        ");
                        $stmt3->execute([$_SESSION['rol']]);

                        $_SESSION['permisos'] = [];

                        foreach ($stmt3->fetchAll(PDO::FETCH_ASSOC) as $permiso) {
                            $_SESSION['permisos'][$permiso['id_modulo']] = [
                                'ver' => (int) $permiso['permiso_ver'],
                                'editar' => (int) $permiso['permiso_editar'],
                                'eliminar' => (int) $permiso['permiso_eliminar']
                            ];
                        }

                        // Redirect based on role
                        header($_SESSION['rol'] === 'admin'
                            ? 'Location: ' . BASE_URL . '/'
                            : 'Location: ' . BASE_URL . '/cliente/facturas');
                        exit;
                    }

                } catch (PDOException $e) {
                    error_log("Login DB Error: " . $e->getMessage());
                    $error = "Error DB: " . $e->getMessage();
                }
            }
        }

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout()
    {
        cerrar_sesion();
    }

    public function showCrearUsuario()
    {
        require_once __DIR__ . '/../Views/auth/crear_usuario.php';
    }

    public function crearUsuario()
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre_usuario'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirm_password = trim($_POST['confirm_password'] ?? '');

            if (empty($nombre) || empty($email) || empty($password)) {
                $error = "Todos los campos son obligatorios.";
            } elseif ($password !== $confirm_password) {
                $error = "Las contraseñas no coinciden.";
            } else {
                try {
                    $stmt = $this->db->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario = ? OR email = ?");
                    $stmt->execute([$nombre, $email]);
                    if ($stmt->fetch()) {
                        $error = "El usuario o email ya existe.";
                    } else {
                        $hashed = password_hash($password, PASSWORD_BCRYPT);
                        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre_usuario, email, password, rol) VALUES (?, ?, ?, 'consultor')");
                        $stmt->execute([$nombre, $email, $hashed]);
                        $success = "Usuario creado exitosamente. <a href='" . BASE_URL . "/login'>Iniciar sesión</a>";
                    }
                } catch (PDOException $e) {
                    $error = "Error al crear usuario: " . $e->getMessage();
                }
            }
        }

        require_once __DIR__ . '/../Views/auth/crear_usuario.php';
    }

    public function showOlvidoContrasena()
    {
        require_once __DIR__ . '/../Views/auth/olvido_contrasena.php';
    }

    public function olvidoContrasena()
    {
        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            if (empty($email)) {
                $error = "Por favor ingrese su correo.";
            } else {
                try {
                    $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
                    $stmt->execute(['email' => $email]);
                    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$usuario) {
                        $error = "No se encontró un usuario con ese correo.";
                    } else {
                        $token = bin2hex(random_bytes(32));
                        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

                        $stmt = $this->db->prepare("UPDATE usuarios SET reset_token = ?, reset_expira = ? WHERE id_usuario = ?");
                        $stmt->execute([$token, $expira, $usuario['id_usuario']]);

                        $this->sendEmail($usuario['email'], $usuario['nombre_usuario'], 'Recuperar contraseña', $token, 'reset');
                        $message = "Se ha enviado un correo para restablecer su contraseña.";
                    }
                } catch (PDOException $e) {
                    $error = "Error en la base de datos.";
                }
            }
        }
        require_once __DIR__ . '/../Views/auth/olvido_contrasena.php';
    }

    public function showResetPassword()
    {
        $token = $_GET['token'] ?? '';
        if (!$token) {
            die("Token inválido.");
        }
        require_once __DIR__ . '/../Views/auth/reset_password.php';
    }

    public function resetPassword()
    {
        $token = $_POST['token'] ?? $_GET['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $message = '';
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($password) || empty($confirm)) {
                $error = "Complete todos los campos.";
            } elseif ($password !== $confirm) {
                $error = "Las contraseñas no coinciden.";
            } else {
                try {
                    $stmt = $this->db->prepare("SELECT id_usuario FROM usuarios WHERE reset_token = ? AND reset_expira > NOW()");
                    $stmt->execute([$token]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($user) {
                        $hashed = password_hash($password, PASSWORD_DEFAULT);
                        $stmtUpdate = $this->db->prepare("UPDATE usuarios SET password = ?, reset_token = NULL, reset_expira = NULL WHERE id_usuario = ?");
                        $stmtUpdate->execute([$hashed, $user['id_usuario']]);
                        $success = "Contraseña actualizada correctamente. <a href='" . BASE_URL . "/login'>Iniciar sesión</a>";
                    } else {
                        $error = "Token inválido o expirado.";
                    }
                } catch (PDOException $e) {
                    $error = "Error al actualizar contraseña.";
                }
            }
        }
        require_once __DIR__ . '/../Views/auth/reset_password.php';
    }

    // --- Magic Login (Code) ---

    public function sendLoginCode()
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);
        $email = trim($input['email'] ?? '');

        if (empty($email)) {
            echo json_encode(['success' => false, 'message' => 'El correo es obligatorio.']);
            exit;
        }

        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$usuario) {
                // To prevent email enumeration, we might say success, but user wants to "validate"
                echo json_encode(['success' => false, 'message' => 'No se encontró una cuenta con este correo.']);
                exit;
            }

            // Generate 6 digit code
            $code = rand(100000, 999999);
            $expira = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            $stmt = $this->db->prepare("UPDATE usuarios SET token_login = ?, token_login_expira = ? WHERE id_usuario = ?");
            $stmt->execute([$code, $expira, $usuario['id_usuario']]);

            // Send Email
            $this->sendEmail($usuario['email'], $usuario['nombre_usuario'], 'Código de acceso GP-Factura.Pro', $code, 'login_code');

            echo json_encode(['success' => true, 'message' => 'Código enviado.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error del servidor.']);
        }
    }

    public function verifyLoginCode()
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);
        $email = trim($input['email'] ?? '');
        $code = trim($input['code'] ?? '');

        if (empty($email) || empty($code)) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
            exit;
        }

        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email AND token_login = :code AND token_login_expira > NOW() LIMIT 1");
            $stmt->execute(['email' => $email, 'code' => $code]);
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$fila) {
                echo json_encode(['success' => false, 'message' => 'Código inválido o expirado.']);
                exit;
            }

            // Success - Log them in
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            session_regenerate_id(true);

            $_SESSION['id_usuario'] = $fila['id_usuario'];
            $_SESSION['nombre_usuario'] = $fila['nombre_usuario'];
            $_SESSION['rol'] = strtolower(trim($fila['rol']));
            $_SESSION['is_superadmin'] = intval($fila['is_superadmin']);
            $_SESSION['email'] = $fila['email'];
            $_SESSION['avatar'] = $fila['avatar'] ?? null;

            // Clear token
            $upd = $this->db->prepare("UPDATE usuarios SET token_login = NULL, token_login_expira = NULL WHERE id_usuario = ?");
            $upd->execute([$fila['id_usuario']]);

            // Load Permissions
            $this->loadPermissions($fila['rol']);

            $redirect = $_SESSION['rol'] === 'admin' ? BASE_URL . '/' : BASE_URL . '/cliente/facturas';
            echo json_encode(['success' => true, 'redirect' => $redirect]);

        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error del servidor.']);
        }
    }

    // --- Google Login ---

    // --- Google Login (Real OAuth 2.0) ---

    private function getGoogleClientId()
    {
        return getenv('GOOGLE_CLIENT_ID') ?: '';
    }

    private function getGoogleClientSecret()
    {
        return getenv('GOOGLE_CLIENT_SECRET') ?: '';
    }


    public function googleLogin()
    {
        // 1. Configuración
        $clientId = $this->getGoogleClientId();
        $redirectUri = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . BASE_URL . "/auth/google/callback";

        // 2. Parámetros de la URL
        $params = [
            'response_type' => 'code',
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'scope' => 'email profile',
            'access_type' => 'online',
            'prompt' => 'select_account'
        ];

        // 3. Redirigir a Google
        $url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query($params);
        header("Location: $url");
        exit;
    }

    public function googleCallback()
    {
        $clientId = $this->getGoogleClientId();
        $clientSecret = $this->getGoogleClientSecret();
        $redirectUri = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . BASE_URL . "/auth/google/callback";

        if (!isset($_GET['code'])) {
            header('Location: ' . BASE_URL . '/login?error=Acceso denegado por Google.');
            exit;
        }

        $code = $_GET['code'];

        // 1. Intercambiar código por Access Token
        $tokenUrl = 'https://oauth2.googleapis.com/token';
        $params = [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $tokenUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Solo para desarrollo local si hay problemas de SSL
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $tokenData = json_decode($response, true);

        if (!isset($tokenData['access_token'])) {
            // Debug info if needed, or simply error
            error_log("Google Token Error: " . print_r($tokenData, true));
            header('Location: ' . BASE_URL . '/login?error=Error al autenticar con Google (Token).');
            exit;
        }

        // 2. Obtener Info del Usuario
        $userInfoUrl = "https://www.googleapis.com/oauth2/v1/userinfo?access_token=" . $tokenData['access_token'];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $userInfoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $userInfoResponse = curl_exec($ch);
        curl_close($ch);

        $googleUser = json_decode($userInfoResponse, true);

        if (!isset($googleUser['email'])) {
            header('Location: ' . BASE_URL . '/login?error=No se pudo obtener el correo de Google.');
            exit;
        }

        $email = $googleUser['email'];

        // 3. Verificar si existe en DB (Misma lógica que antes)
        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($fila) {
                // Login
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                session_regenerate_id(true);
                $_SESSION['id_usuario'] = $fila['id_usuario'];
                $_SESSION['nombre_usuario'] = $fila['nombre_usuario'];
                $_SESSION['rol'] = strtolower(trim($fila['rol']));
                $_SESSION['is_superadmin'] = intval($fila['is_superadmin']);
                $_SESSION['email'] = $fila['email'];
                $_SESSION['avatar'] = $fila['avatar'] ?? null;

                $this->loadPermissions($fila['rol']);

                header($_SESSION['rol'] === 'admin' ? 'Location: ' . BASE_URL . '/' : 'Location: ' . BASE_URL . '/cliente/facturas');
                exit;
            } else {
                header('Location: ' . BASE_URL . '/login?error=Este correo Google (' . urlencode($email) . ') no está registrado en nuestro sistema.');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: ' . BASE_URL . '/login?error=Error del servidor.');
            exit;
        }
    }


    // --- Helper Methods ---

    private function loadPermissions($rol)
    {
        $stmt3 = $this->db->prepare("
            SELECT id_modulo, permiso_ver, permiso_editar, permiso_eliminar
            FROM permisos_roles
            WHERE rol = ?
        ");
        $stmt3->execute([$rol]);

        $_SESSION['permisos'] = [];

        foreach ($stmt3->fetchAll(PDO::FETCH_ASSOC) as $permiso) {
            $_SESSION['permisos'][$permiso['id_modulo']] = [
                'ver' => (int) $permiso['permiso_ver'],
                'editar' => (int) $permiso['permiso_editar'],
                'eliminar' => (int) $permiso['permiso_eliminar']
            ];
        }
    }

    private function sendEmail($to, $name, $subject, $content, $type = 'reset')
    {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'gpfacturapro@gmail.com';
            $mail->Password = 'qldpshdyzgwoeeha'; // App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('gpfacturapro@gmail.com', 'GP-Factura.Pro');
            $mail->addAddress($to, $name);
            $mail->isHTML(true);
            $mail->Subject = $subject;

            // Template selection
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];

            if ($type === 'reset') {
                $link = $protocol . '://' . $host . BASE_URL . "/reset-password?token=$content";

                $body = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #0d1117; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\'; color: #ffffff;">
    <center>
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #0d1117; margin: 0 auto; border-collapse: collapse;">
            <!-- Header -->
            <tr>
                <td style="padding: 30px 20px; border-bottom: 1px solid #21262d;">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td align="left" style="font-size: 20px; font-weight: bold; color: #ffffff;">
                                <span style="color: #ff3333; font-size: 24px;">&#9830;</span> GP-Factura.Pro
                            </td>
                            <td align="right">
                                <a href="' . $protocol . '://' . $host . BASE_URL . '/login" style="background-color: #1f6feb; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: bold; display: inline-block; font-family: sans-serif;">Iniciar Sesión</a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Main Content -->
            <tr>
                <td align="center" style="padding: 50px 20px;">
                    <!-- Lock Icon -->
                    <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                        <tr>
                            <td style="width: 80px; height: 80px; background-color: #1f6feb; border-radius: 20px; text-align: center; vertical-align: middle;">
                                <span style="font-size: 40px; color: #ffffff;">&#128274;</span>
                            </td>
                        </tr>
                    </table>
                    
                    <h1 style="font-size: 26px; font-weight: bold; margin-top: 30px; margin-bottom: 10px; color: #ffffff;">Recuperación de Contraseña</h1>
                    
                    <p style="font-size: 18px; color: #7d8590; margin-top: 0; margin-bottom: 30px;">
                        Hola, <strong style="color: #ffffff;">' . htmlspecialchars($name) . '</strong>
                    </p>
                    
                    <p style="font-size: 16px; color: #8b949e; line-height: 1.6; margin-bottom: 40px; max-width: 480px; margin-left: auto; margin-right: auto;">
                        Hemos recibido una solicitud para restablecer la contraseña de tu cuenta. 
                        Para continuar con el proceso, haz clic en el siguiente botón:
                    </p>

                    <!-- Button -->
                    <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                        <tr>
                            <td align="center" style="background-color: #1f6feb; border-radius: 6px;">
                                <a href="' . $link . '" style="display: inline-block; padding: 16px 32px; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: bold; font-family: sans-serif;">Restablecer Contraseña</a>
                            </td>
                        </tr>
                    </table>

                    <div style="margin-top: 40px; font-size: 14px; color: #484f58;">
                        <p style="margin: 5px 0;">Si no solicitaste este cambio, ignora este correo.</p>
                        <p style="margin: 5px 0;">Este enlace expirará en 1 hora.</p>
                    </div>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="padding: 30px 20px; text-align: center; border-top: 1px solid #21262d; background-color: #0d1117;">
                    <div style="font-size: 16px; font-weight: bold; color: #ffffff; margin-bottom: 15px;">
                        <span style="color: #ff3333; font-size: 20px;">&#9830;</span> GP-Factura.Pro
                    </div>
                    <p style="font-size: 12px; color: #8b949e; margin-bottom: 10px;">
                        <a href="#" style="color: #58a6ff; text-decoration: none;">Privacidad</a> &bull; 
                        <a href="#" style="color: #58a6ff; text-decoration: none;">Contacto</a>
                    </p>
                    <p style="font-size: 12px; color: #484f58; margin: 0;">
                        &copy; ' . date("Y") . ' GP-Factura.Pro. Todos los derechos reservados.
                    </p>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>';
            } elseif ($type === 'login_code') {
                $body = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #0d1117; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\'; color: #ffffff;">
    <center>
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #0d1117; margin: 0 auto; border-collapse: collapse;">
            <!-- Header -->
            <tr>
                <td style="padding: 30px 20px; border-bottom: 1px solid #21262d;">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td align="left" style="font-size: 20px; font-weight: bold; color: #ffffff;">
                                <span style="color: #ff3333; font-size: 24px;">&#9830;</span> GP-Factura.Pro
                            </td>
                            <td align="right">
                                <a href="' . $protocol . '://' . $host . BASE_URL . '/login" style="background-color: #1f6feb; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: bold; display: inline-block; font-family: sans-serif;">Iniciar Sesión</a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Main Content -->
            <tr>
                <td align="center" style="padding: 50px 20px;">
                    <!-- Magic Icon -->
                    <table border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                        <tr>
                            <td style="width: 80px; height: 80px; background-color: #1f6feb; border-radius: 20px; text-align: center; vertical-align: middle;">
                                <span style="font-size: 40px; color: #ffffff;">&#128273;</span>
                            </td>
                        </tr>
                    </table>
                    
                    <h1 style="font-size: 26px; font-weight: bold; margin-top: 30px; margin-bottom: 10px; color: #ffffff;">Código de Acceso</h1>
                    
                    <p style="font-size: 18px; color: #7d8590; margin-top: 0; margin-bottom: 30px;">
                        Hola, <strong style="color: #ffffff;">' . htmlspecialchars($name) . '</strong>
                    </p>
                    
                    <p style="font-size: 16px; color: #8b949e; line-height: 1.6; margin-bottom: 20px; max-width: 480px; margin-left: auto; margin-right: auto;">
                        Tu código de verificación para ingresar es:
                    </p>

                    <!-- Code Box -->
                    <div style="background-color: #161b22; inherit; padding: 24px; border-radius: 12px; border: 1px solid #30363d; display: inline-block; margin-bottom: 30px;">
                        <span style="font-size: 32px; font-family: monospace; font-weight: bold; color: #ffffff; letter-spacing: 5px;">' . $content . '</span>
                    </div>

                    <p style="font-size: 14px; color: #7d8590; margin: 0;">Este código expira en 15 minutos.</p>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="padding: 30px 20px; text-align: center; border-top: 1px solid #21262d; background-color: #0d1117;">
                    <div style="font-size: 16px; font-weight: bold; color: #ffffff; margin-bottom: 15px;">
                        <span style="color: #ff3333; font-size: 20px;">&#9830;</span> GP-Factura.Pro
                    </div>
                    <p style="font-size: 12px; color: #8b949e; margin-bottom: 10px;">
                        <a href="#" style="color: #58a6ff; text-decoration: none;">Privacidad</a> &bull; 
                        <a href="#" style="color: #58a6ff; text-decoration: none;">Contacto</a>
                    </p>
                    <p style="font-size: 12px; color: #484f58; margin: 0;">
                        &copy; ' . date("Y") . ' GP-Factura.Pro. Todos los derechos reservados.
                    </p>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>';
            } else {
                $body = $content;
            }

            $mail->Body = $body;
            $mail->send();
        } catch (Exception $e) {
            error_log("Mail Error: " . $mail->ErrorInfo);
        }
    }
}
