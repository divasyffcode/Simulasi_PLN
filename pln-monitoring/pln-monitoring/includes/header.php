<?php
session_start();
// $active_menu diisi di setiap halaman sebelum include header ini
if (!isset($active_menu)) {
    $active_menu = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PLN Monitoring - Kendaraan & Driver</title>
    <link rel="stylesheet" href="/pln-monitoring/assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-brand">
        <img src="/pln-monitoring/assets/images/plnlogo.png" alt="Logo PLN" class="topbar-logo">
        <div>
            <div class="topbar-title">PLN Monitoring</div>
            <div class="topbar-subtitle">SISTEM KELAYAKAN &amp; KONTROL ARMADA</div>
        </div>
    </div>

    <nav class="topbar-menu">
        <a href="/pln-monitoring/data-utama/index.php" class="<?= $active_menu === 'data-utama' ? 'active' : '' ?>">
            <span class="menu-icon"></span> Data Utama
        </a>
        <a href="/pln-monitoring/kondisi-kendaraan/index.php" class="<?= $active_menu === 'kondisi-kendaraan' ? 'active' : '' ?>">
            <span class="menu-icon"></span> Kondisi Kendaraan
        </a>
        <a href="/pln-monitoring/kondisi-driver/index.php" class="<?= $active_menu === 'kondisi-driver' ? 'active' : '' ?>">
            <span class="menu-icon"></span> Profil Driver
        </a>
        <a href="/pln-monitoring/kegiatan-operasional/index.php" class="<?= $active_menu === 'kegiatan-operasional' ? 'active' : '' ?>">
            <span class="menu-icon"></span> Kegiatan Operasional
        </a>
        <a href="/pln-monitoring/cetak-laporan/index.php" class="<?= $active_menu === 'cetak-laporan' ? 'active' : '' ?>">
            <span class="menu-icon"></span> Cetak Laporan
        </a>
    </nav>

    <div class="topbar-user">

Halo,
<b><?= $_SESSION['username'] ?? 'Admin'; ?></b>

|

<a href="/pln-monitoring/logout.php">Logout</a>

</div>
</header>

<main class="main-content">
    <div class="main-body">
