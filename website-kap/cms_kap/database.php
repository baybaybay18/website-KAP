<?php
/**
 * File Koneksi Database
 * Mengelola koneksi ke database menggunakan PDO untuk keamanan.
 */

require_once 'config.php';

function get_pdo_connection() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (\PDOException $e) {
        // Pada production, jangan tampilkan error detail. Cukup log error.
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}
?>
