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
                    $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE nombre_usuario = :usuario LIMIT 1");
                    $stmt->execute(['usuario' => $usuario]);
                    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$fila || !password_verify($password, $fila['password'])) {
                        $error = "Usuario o contraseña incorrectos.";
                    } else {
                        session_regenerate_id(true);

                        $_SESSION['id_usuario'] = $fila['id_usuario'];
                        $_SESSION['nombre'] = $fila['nombre_usuario'];
                        $_SESSION['rol'] = strtolower(trim($fila['rol']));
                        $_SESSION['is_superadmin'] = intval($fila['is_superadmin']);

                        // CARGAR PERMISOS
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

                        // REDIRECCIÓN FINAL
                        header($_SESSION['rol'] === 'admin'
                            ? 'Location: ' . BASE_URL . '/'
                            : 'Location: ' . BASE_URL . '/cliente/facturas');
                        exit;
                    }

                } catch (PDOException $e) {
                    // VERBOSE ERROR FOR DEBUGGING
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
                        // Default role: 'cliente' or 'consultor' based on business logic. Assuming 'cliente' for outside registration or 'consultor' as safe default.
                        // Based on SQL dump, roles are 'admin', 'facturador', 'consultor'.
                        // Let's use 'consultor' as a safe default for new self-registered users.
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
                        // Generate token
                        $token = bin2hex(random_bytes(32));
                        $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

                        $stmt = $this->db->prepare("UPDATE usuarios SET reset_token = ?, reset_expira = ? WHERE id_usuario = ?");
                        $stmt->execute([$token, $expira, $usuario['id_usuario']]);

                        // Send email using PHPMailer
                        try {
                            $mail = new PHPMailer(true);

                            $mail->isSMTP();
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'gpfacturapro@gmail.com';
                            $mail->Password = 'qldpshdyzgwoeeha';
                            $mail->SMTPSecure = 'tls';
                            $mail->Port = 587;

                            $mail->setFrom('gpfacturapro@gmail.com', 'GP-Factura.Pro');
                            $mail->addAddress($usuario['email'], $usuario['nombre_usuario']);
                            $mail->isHTML(true);
                            $mail->Subject = 'Recuperar contraseña GP-Factura.Pro';

                            // Build full URL with protocol and host
                            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                            $host = $_SERVER['HTTP_HOST'];
                            $link = $protocol . '://' . $host . BASE_URL . "/reset-password?token=$token";
                            $mail->Body = "
                            <div style='font-family: \"Helvetica Neue\", Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #eee;'>
                                <!-- Header -->
                                <div style='background-color: #e6f4ff; padding: 20px 30px; text-align: center;'>
                                    <table width='100%'>
                                        <tr>
                                            <td style='text-align: left;'>
                                                <span style='font-weight: bold; font-size: 20px; color: #0056b3;'>🔷 GP-Factura.Pro</span>
                                            </td>
                                            <td style='text-align: right;'>
                                                <a href='" . $protocol . '://' . $host . BASE_URL . "/login' style='background-color: #007bff; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-size: 14px; font-weight: bold;'>Iniciar Sesión</a>
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <!-- Body -->
                                <div style='padding: 40px 30px; text-align: center;'>
                                    <!-- Icon -->
                                    <div style='margin-bottom: 25px;'>
                                        <div style='background-color: #007bff; color: white; width: 60px; height: 60px; border-radius: 15px; display: inline-block; line-height: 60px; font-size: 30px;'>
                                            🔒
                                        </div>
                                    </div>

                                    <h1 style='color: #333; font-size: 24px; margin-bottom: 10px; margin-top: 0;'>Recuperación de Contraseña</h1>
                                    
                                    <p style='color: #666; font-size: 16px; margin-bottom: 5px;'>Hola, <strong>{$usuario['nombre_usuario']}</strong></p>
                                    
                                    <p style='color: #555; font-size: 14px; line-height: 1.6; margin-bottom: 30px;'>
                                        Hemos recibido una solicitud para restablecer la contraseña de tu cuenta. 
                                        Para continuar con el proceso, haz clic en el siguiente botón:
                                    </p>

                                    <!-- Button -->
                                    <div style='margin-bottom: 30px;'>
                                        <a href='$link' style='background-color: #007bff; color: white; text-decoration: none; padding: 12px 30px; border-radius: 25px; font-size: 16px; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px rgba(0,123,255,0.25);'>Restablecer Contraseña</a>
                                    </div>

                                    <p style='color: #999; font-size: 12px; margin-bottom: 40px; line-height: 1.5;'>
                                        Si no solicitaste este cambio, es importante que nos contactes inmediatamente.<br>
                                        Este enlace expirará en 1 hora.
                                    </p>

                                    <!-- Security Tips -->
                                    <div style='background-color: #e6f4ff; padding: 25px; border-radius: 10px; text-align: left;'>
                                        <h3 style='color: #0056b3; font-size: 16px; margin-top: 0; margin-bottom: 15px; text-align: center; font-weight: bold;'>Consejos de Seguridad</h3>
                                        <ul style='color: #555; font-size: 13px; padding-left: 20px; margin: 0; line-height: 1.6;'>
                                            <li style='margin-bottom: 8px;'>Cambia tu contraseña regularmente.</li>
                                            <li style='margin-bottom: 8px;'>Habilita la autenticación de dos factores si está disponible.</li>
                                            <li style='margin-bottom: 0;'>Cierra sesión en dispositivos que no sean tuyos.</li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Footer -->
                                <div style='background-color: #001f3f; color: white; padding: 30px; text-align: center;'>
                                    <div style='font-weight: bold; font-size: 18px; margin-bottom: 15px;'>
                                       🔷 GP-Factura.Pro
                                    </div>
                                    <p style='font-size: 12px; color: #aab; margin: 0; line-height: 1.5;'>
                                        <a href='#' style='color: #aab; text-decoration: none;'>Privacidad</a> • 
                                        <a href='mailto:gpfacturapro@gmail.com' style='color: #aab; text-decoration: none;'>Contacto</a>
                                    </p>
                                    <p style='font-size: 11px; color: #667; margin-top: 10px;'>
                                        &copy; " . date('Y') . " GP-Factura.Pro. Todos los derechos reservados.
                                    </p>
                                </div>
                            </div>";

                            $mail->send();
                            $message = "Se ha enviado un correo para restablecer su contraseña. Puede demorar un poco, por favor, tenga paciencia";
                        } catch (Exception $e) {
                            $error = "No se pudo enviar el correo. Error: " . $mail->ErrorInfo;
                        }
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
                    // Validate token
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
}
