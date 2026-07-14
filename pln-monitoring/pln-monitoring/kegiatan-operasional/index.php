<?php
require_once __DIR__ . '/../config/database.php';
$active_menu = 'kegiatan-operasional';
require_once __DIR__ . '/../includes/header.php';

// Ambil parameter pencarian jika ada
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    // Query langsung ke tabel perjalanan tanpa INNER JOIN karena nama_driver sudah ada di tabel p
    $queryStr = "SELECT p.* FROM perjalanan p WHERE 1=1";
    $params = [];

    if ($search !== '') {
        $queryStr .= " AND (p.nama_driver LIKE :search OR p.tipe_kendaraan LIKE :search OR p.rute_perjalanan LIKE :search)";
        $params['search'] = "%$search%";
    }

    $queryStr .= " ORDER BY p.id DESC"; // Menggunakan kolom 'id' sesuai struktur tabel
    $stmt = $pdo->prepare($queryStr);
    $stmt->execute($params);
    $riwayat_perjalanan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='panel'><p style='color:red;'>Gagal memuat data perjalanan: " . $e->getMessage() . "</p></div>";
    $riwayat_perjalanan = [];
}
?>

<!-- Panel Utama Riwayat Aktivitas Perjalanan -->
<div class="panel">
    <div class="panel-title" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <span>Riwayat Aktivitas Perjalanan</span>
        <!-- Tombol Tambah Data -->
        <a href="tambah.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 14px; text-decoration: none; border-radius: 4px; background: #007bff; color: #fff; font-weight: bold;">
            + Tambah Log Perjalanan
        </a>
    </div>

    <!-- Form Pencarian / Filter -->
    <form method="GET" action="" style="margin-bottom: 20px; display: flex; gap: 10px;">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari driver, kendaraan, rute..." style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px; min-width: 250px; font-size: 14px;">
        <button type="submit" style="padding: 6px 15px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">Cari</button>
        <?php if ($search !== ''): ?>
            <a href="index.php" style="padding: 6px 15px; background: #e2e3e5; color: #333; text-decoration: none; border-radius: 4px; align-self: center; font-size: 14px;">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Tabel Riwayat Perjalanan -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; text-align: left;">
                    <th style="padding: 12px; border: 1px solid #dee2e6; width: 50px; text-align: center;">No</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Nama Driver</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Tipe Kendaraan</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Rute Perjalanan</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Waktu Berangkat</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Waktu Selesai</th>
                    <th style="padding: 12px; border: 1px solid #dee2e6;">Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($riwayat_perjalanan) > 0): ?>
                    <?php $no = 1; foreach ($riwayat_perjalanan as $row): ?>
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;"><?= $no++ ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; font-weight: bold; color: #0056b3;"><?= htmlspecialchars($row['nama_driver']) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6"><?= htmlspecialchars($row['tipe_kendaraan']) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($row['rute_perjalanan']) ?></td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; white-space: nowrap;">
                                <?= date('d M Y - H:i', strtotime($row['jam_berangkat'])) ?> WIB
                            </td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; white-space: nowrap;">
                                <?= date('d M Y - H:i', strtotime($row['jam_selesai'])) ?> WIB
                            </td>
                            <td style="padding: 12px; border: 1px solid #dee2e6; color: #666; font-style: italic;">
                                <?= !empty($row['catatan']) ? htmlspecialchars($row['catatan']) : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="padding: 25px; text-align: center; color: #888;">Belum ada riwayat aktivitas perjalanan yang tercatat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>