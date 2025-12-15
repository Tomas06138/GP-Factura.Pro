<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'facturacion_electronica';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// --- Cargar resolución DIAN ---
$stmt_res = $pdo->query("SELECT * FROM resolucion_dian WHERE estado = 'activa' LIMIT 1");
$resolucion = $stmt_res->fetch(PDO::FETCH_ASSOC);
