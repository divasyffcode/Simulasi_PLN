<?php
require_once __DIR__ . '/../config/database.php';
$active_menu = 'kondisi-driver';
require_once __DIR__ . '/../includes/header.php';

// Ambil parameter pencarian dan filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

// 1. Query untuk Metrik / Ringkasan
$totalDriver = $pdo->query("SELECT COUNT(*) FROM driver")->fetchColumn();
$driverAktif = $pdo->query("SELECT COUNT(*) FROM driver WHERE status_driver = 'Aktif'")->fetchColumn();
$driverCuti  = $pdo->query("SELECT COUNT(*) FROM driver WHERE status_driver IN ('Cuti','Sakit')")->fetchColumn();
$simExpiring = $pdo->query("
    SELECT COUNT(*) FROM driver
    WHERE tgl_berlaku_sim <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
")->fetchColumn();

// 2. Query Utama untuk Tabel (Dengan Fitur Cari & Filter)
$queryStr = "SELECT * FROM driver WHERE 1=1";
$params = [];

if ($search !== '') {
    $queryStr .= " AND (nama_driver LIKE :search OR no_sim LIKE :search)";
    $params['search'] = "%$search%";
}

if ($filter_status !== '') {
    $queryStr .= " AND status_driver = :status";
    $params['status'] = $filter_status;
}

$queryStr .= " ORDER BY id_driver DESC"; 
$stmt = $pdo->prepare($queryStr);
$stmt->execute($params);
$drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Grid Statistik -->
<div class="stat-grid">
    <div class="stat-card stat-blue">
        <div class="stat-label">Total driver</div>
        <div class="stat-value"><?= $totalDriver ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Driver aktif</div>
        <div class="stat-value"><?= $driverAktif ?></div>
    </div>
    <div class="stat-card stat-amber">
        <div class="stat-label">Cuti / sakit</div>
        <div class="stat-value"><?= $driverCuti ?></div>
    </div>
    <div class="stat-card stat-red">
        <div class="stat-label">SIM segera expired</div>
        <div class="stat-value"><?= $simExpiring ?></div>
    </div>
</div>

<!-- Panel Utama yang Diperbarui -->
<div class="panel">
    <div class="panel-title" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <span>Daftar Driver</span>
        <!-- Tombol Tambah Data -->
        <a href="tambah.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 14px; text-decoration: none; border-radius: 4px; background: #007bff; color: #fff;">
            + Tambah Driver
        </a>
    </div>

    <!-- Form Cari & Filter -->
    <form method="GET" action="" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama / no SIM..." style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px; min-width: 200px;">
        
        <select name="status" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">-- Semua Status --</option>
            <option value="Aktif" <?= $filter_status === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="Cuti" <?= $filter_status === 'Cuti' ? 'selected' : '' ?>>Cuti</option>
            <option value="Sakit" <?= $filter_status === 'Sakit' ? 'selected' : '' ?>>Sakit</option>
        </select>

        <button type="submit" style="padding: 6px 15px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">Filter</button>
        <?php if ($search !== '' || $filter_status !== ''): ?>
            <a href="index.php" style="padding: 6px 15px; background: #e2e3e5; color: #333; text-decoration: none; border-radius: 4px; align-self: center; font-size: 14px;">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Tabel Data Driver -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; text-align: left;">
                    <th style="padding: 12px; border: 1px solid #dee2e6; width: 50px; text-align: center;">No</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6; width: 70px; text-align: center;">Foto</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Nama Driver</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">No. SIM</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Jenis SIM</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Tgl Berlaku SIM</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Status</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6; width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($drivers) > 0): ?>
                    <?php $no = 1; foreach ($drivers as $row): ?>
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;"><?= $no++ ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;">
                                <!-- Menggunakan 'dokumen_sim' sesuai kolom database yang di-update di berkas edit.php -->
                                <?php if (!empty($row['dokumen_sim']) && file_exists(__DIR__ . '/../uploads/' . $row['dokumen_sim'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($row['dokumen_sim']) ?>" alt="Foto driver" style="width:85px; height:85px; object-fit:cover; border-radius:50%; border: 1px solid #ddd;">
                                <?php else: ?>
                                    <div style="width:85px; height:85px; background:#eee; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:9px; color:#999; margin:0 auto; border: 1px solid #ddd;">No Foto</div>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; font-weight: bold;"><?= htmlspecialchars($row['nama_driver']) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($row['no_sim']) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($row['jenis_sim']) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6;"><?= date('d-m-Y', strtotime($row['tgl_berlaku_sim'])) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6;">
                                <?php 
                                $badgeColor = '#28a745'; // Hijau untuk Aktif
                                if (in_array($row['status_driver'], ['Cuti', 'Sakit'])) {
                                    $badgeColor = '#ffc107'; // Kuning/Amber
                                }
                                ?>
                                <span style="background: <?= $badgeColor ?>; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                    <?= htmlspecialchars($row['status_driver']) ?>
                                </span>
                            </td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;">
                                <a href="edit.php?id=<?= $row['id_driver'] ?>" style="color: #ffc107; margin-right: 10px; text-decoration: none; font-weight: bold;">Edit</a>
                                <a href="hapus.php?id=<?= $row['id_driver'] ?>" onclick="return confirm('Yakin ingin menghapus driver ini?')" style="color: #dc3545; text-decoration: none; font-weight: bold;">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="padding: 20px; text-align: center; color: #888;">Tidak ada data driver ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>