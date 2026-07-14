<?php
date_default_timezone_set('Asia/Jakarta');
// Konfigurasi koneksi database
// Sesuaikan dengan pengaturan Laragon di komputer kamu

$host    = 'localhost';
$dbname  = 'pln_monitoring';
$user    = 'root';
$pass    = ''; // Default Laragon adalah kosong

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}