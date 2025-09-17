<?php
/**
 * File Konfigurasi
 * Berisi semua pengaturan dasar untuk aplikasi.
 */

// Pengaturan Database
define('DB_HOST', 'localhost'); // Ganti dengan host database Anda
define('DB_USER', 'root');      // Ganti dengan username database Anda
define('DB_PASS', '');          // Ganti dengan password database Anda
define('DB_NAME', 'cms_kap');   // Ganti dengan nama database Anda

// Pengaturan Aplikasi
define('APP_NAME', 'KAP DR. KARSAM CPA - CMS');
define('BASE_URL', 'http://localhost/cms_kap_project'); // Ganti dengan URL root proyek Anda

// Mulai session
session_start();
?>
