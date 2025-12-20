<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// CARGAR VARIABLES DE ENTORNO (.env)
// ============================================
// Prioridad: .env.local (desarrollo) > .env (producción)
$envFile = __DIR__ . '/../../.env.local';
if (!file_exists($envFile)) {
    $envFile = __DIR__ . '/../../.env';
}

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Set as environment variable if not already set
            if (!getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// ============================================
// CONFIGURACIÓN DE BASE DE DATOS
// ============================================
// Use environment variables with fallback to defaults (for backward compatibility)
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'facturacion_electronica';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

// ============================================
// CONFIGURACIÓN DE URL PÚBLICA PARA QR CODES
// ============================================
// Esta URL se usa para generar códigos QR que deben ser accesibles desde celulares
$publicUrl = getenv('PUBLIC_URL');

if (!$publicUrl) {
    // Fallback: Detección automática para desarrollo local
    $server_ip = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';
    $host_ip = ($server_ip === '::1') ? 'localhost' : $server_ip;
    $publicUrl = "http://$host_ip/GP-Factura.Pro";
}

define('PUBLIC_URL', $publicUrl);

// ============================================
// CONFIGURACIÓN DE APLICACIÓN
// ============================================
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true' || getenv('APP_DEBUG') === '1');
define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'America/Bogota');

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// ============================================
// CONEXIÓN A BASE DE DATOS
// ============================================
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    if (APP_DEBUG) {
        die("Error de conexión: " . $e->getMessage());
    } else {
        die("Error de conexión a la base de datos. Por favor, contacte al administrador.");
    }
}

// --- Cargar resolución DIAN ---
$stmt_res = $pdo->query("SELECT * FROM resolucion_dian WHERE estado = 'activa' LIMIT 1");
$resolucion = $stmt_res->fetch(PDO::FETCH_ASSOC);

