<?php
require_once __DIR__ . '/../config/database.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM kendaraan WHERE id_kendaraan = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;
