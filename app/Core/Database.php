<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        // Load config
        // Note: In a real MVC, config should be loaded differently, but for now we reuse the existing file logic or just hardcode/env
        // Let's assume we can include the config file to get credentials, or better, parse it.
        // For this refactor, let's try to load the existing config variables if possible, or just define them here.
        // Given the existing config.php is simple, let's just use the credentials directly or require it.

        // However, require_once might conflict if it declares global variables.
        // Let's try to read the config file or just use standard credentials for XAMPP default.

        $host = 'localhost';
        $db = 'facturacion_electronica';
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage(), (int) $e->getCode());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->pdo;
    }
}
