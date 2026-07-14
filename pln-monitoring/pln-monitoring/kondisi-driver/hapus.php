<?php
require_once __DIR__ . '/../config/database.php';

// Pastikan ada parameter ID yang dikirim melalui URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_driver = $_GET['id'];

    try {
        // Query untuk menghapus data driver berdasarkan id_driver
        // Sesuai dengan primary key di database-mu (misal: id_driver)
        $stmt = $pdo->prepare("DELETE FROM driver WHERE id_driver = :id");
        $stmt->execute(['id' => $id_driver]);
        
        // Jika berhasil dihapus, langsung alihkan kembali ke halaman utama driver
        header("Location: index.php");
        exit;
        
    } catch (PDOException $e) {
        // Jika ada error database (misal relasi foreign key)
        echo "Gagal menghapus data: " . $e->getMessage();
    }
} else {
    // Jika diakses tanpa ID yang valid, kembalikan ke index
    header("Location: index.php");
    exit;
}