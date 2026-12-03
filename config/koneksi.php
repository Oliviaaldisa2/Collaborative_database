<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv('DB_HOST') ?: '127.0.0.1';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db   = getenv('DB_NAME') ?: 'db_collab_kelompok3';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    die('Koneksi database gagal. Jalankan MySQL/MariaDB dan impor migration/inventory_barang.sql.');
}

mysqli_set_charset($conn, 'utf8mb4');
?>