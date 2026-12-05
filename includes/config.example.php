<?php
// Salin file ini menjadi config.php lalu isi dengan data asli.
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_promptpedia');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/promptpedia');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Detail error tidak ditampilkan ke pengunjung agar info sensitif tidak bocor
    error_log($e->getMessage());
    die('Terjadi kesalahan koneksi database.');
}

define('ADMIN_EMAIL', 'admin@example.com');
define('MAIL_FROM', 'noreply@example.com');