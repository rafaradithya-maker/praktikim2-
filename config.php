<?php
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: 3306;
$user = getenv('DB_USER') ?: 'praktikum2_user';
$password = getenv('DB_PASSWORD') ?: 'praktikum2pass';
$dbname = getenv('DB_NAME') ?: 'praktikum2';

$conn = mysqli_connect($host, $user, $password, $dbname, $port);

if (!$conn) {
    die("Koneksi MySQL Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>