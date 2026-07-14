<?php
// 1. Memuat koneksi database
require_once __DIR__ . '/../config/database.php';

// 2. Mengatur menu aktif untuk komponen header
$active_menu = 'data-utama';

// 3. Eksekusi query statistik bawaan dashboard utama
try {
    $totalKendaraan = $pdo->query("SELECT COUNT(*) FROM kendaraan")->fetchColumn();
    $totalDriver    = $pdo->query("SELECT COUNT(*) FROM driver")->fetchColumn();
    $kendaraanAktif = $pdo->query("SELECT COUNT(*) FROM kendaraan WHERE status_kendaraan = 'Aktif'")->fetchColumn();
    
    // DISINKRONKAN: Menghitung total kegiatan perjalanan dari tabel perjalanan
    $totalKegiatan  = $pdo->query("SELECT COUNT(*) FROM perjalanan")->fetchColumn();
} catch (PDOException $e) {
    $totalKendaraan = 0;
    $totalDriver    = 0;
    $kendaraanAktif = 0;
    $totalKegiatan  = 0;
}

// 4. DISINKRONKAN: Eksekusi query tambahan untuk tabel monitor perjalanan terbaru (Tanpa INNER JOIN)
try {
    $queryLog = "SELECT p.* 
                 FROM perjalanan p
                 ORDER BY p.id DESC 
                 LIMIT 5";
    $stmtLog = $pdo->query($queryLog);
    $log_perjalanan = $stmtLog->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $log_perjalanan = [];
}

// 5. Query untuk pasangan Unit Kendaraan & Driver beserta foto (Disinkronkan dengan id_driver_tetap)
try {
    $queryUnitDriver = "SELECT k.plat_nomor, k.foto_kendaraan, k.jenis_kendaraan, k.status_kendaraan, k.unit_kerja,
                               d.nama_driver, d.foto_driver, d.status_driver
                        FROM kendaraan k
                        LEFT JOIN driver d ON k.id_driver_tetap = d.id_driver
                        ORDER BY k.plat_nomor ASC";
    $stmtUnitDriver = $pdo->query($queryUnitDriver);
    $unit_driver_list = $stmtUnitDriver->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $unit_driver_list = [];
}

// 6. Memuat header tampilan layout
require_once __DIR__ . '/../includes/header.php';
?>

<h1 style="font-size:24px; margin:0 0 20px 0;"> Dashboard Utama</h1>

<div class="stat-grid">
    <div class="stat-card stat-blue">
        <div class="stat-label">Total kendaraan</div>
        <div class="stat-value"><?= $totalKendaraan ?></div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Driver Aktif</div>
        <div class="stat-value"><?= $totalDriver ?></div>
    </div>
    <div class="stat-card stat-amber">
        <div class="stat-label">Kendaraan aktif</div>
        <div class="stat-value"><?= $kendaraanAktif ?></div>
    </div>
    <div class="stat-card stat-teal">
        <div class="stat-label">Total Kegiatan</div>
        <div class="stat-value"><?= $totalKegiatan ?></div>
    </div>
</div>

<!-- Komponen Riwayat Perjalanan Terbaru di Dashboard -->
<div class="panel" style="margin-top: 25px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); width: 100%; box-sizing: border-box;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 2px solid #f4f5f7; padding-bottom: 10px;">
        <h3 style="margin: 0; font-size: 18px; color: #333; font-weight: bold;">⏱️ Monitor Perjalanan Terbaru</h3>
        <a href="../kegiatan-operasional/index.php" style="font-size: 13px; color: #007bff; text-decoration: none; font-weight: bold;">Lihat Semua &rarr;</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="background-color: #f8f9fa; text-align: left; border-bottom: 1px solid #dee2e6;">
                    <th style="padding: 10px; color: #555;">Driver</th>
                    <th style="padding: 10px; color: #555;">Kendaraan</th>
                    <th style="padding: 10px; color: #555;">Rute</th>
                    <th style="padding: 10px; color: #555;">Jam Berangkat</th>
                    <th style="padding: 10px; color: #555; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($log_perjalanan) > 0): ?>
                    <?php foreach ($log_perjalanan as $log): 
                        $waktu_sekarang = time();
                        $waktu_selesai = strtotime($log['jam_selesai']);
                        $is_selesai = ($waktu_sekarang > $waktu_selesai);
                    ?>
                        <tr style="border-bottom: 1px solid #f1f1f1;">
                            <td style="padding: 12px 10px; font-weight: bold; color: #0056b3;">
                                <?= htmlspecialchars($log['nama_driver']) ?>
                            </td>
                            <td style="padding: 12px 10px; color: #333;">
                                <?= htmlspecialchars($log['tipe_kendaraan']) ?>
                            </td>
                            <td style="padding: 12px 10px; color: #666;">
                                <?= htmlspecialchars($log['rute_perjalanan']) ?>
                            </td>
                            <td style="padding: 12px 10px; color: #444; font-size: 13px;">
                                <?= date('d M - H:i', strtotime($log['jam_berangkat'])) ?> WIB
                            </td>
                            <td style="padding: 12px 10px; text-align: center;">
                                <?php if ($is_selesai): ?>
                                    <span style="background: #e2e3e5; color: #383d41; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: bold;">Selesai</span>
                                <?php else: ?>
                                    <span style="background: #e8f5e9; color: #2e7d32; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: bold;">Jalan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #888; font-style: italic;">Belum ada log perjalanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 🚗 Opsi Unit & Driver (Telah Disinkronkan Sesuai Database) -->
<div class="panel" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 20px; width: 100%; box-sizing: border-box;">
    <div class="panel-title" style="font-weight: bold; font-size: 18px; margin-bottom: 15px; border-bottom: 2px solid #f4f5f7; padding-bottom: 10px; color: #333;">
        🚗 Opsi Unit & Driver
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="background-color: #f8f9fa; text-align: left; border-bottom: 1px solid #dee2e6;">
                    <th style="padding: 12px 10px; color: #555; width: 150px;">Foto Kendaraan</th>
                    <th style="padding: 12px 10px; color: #555; width: 120px;">Plat Nomor</th>
                    <th style="padding: 12px 10px; color: #555;">Jenis & Unit Kerja</th>
                    <th style="padding: 12px 10px; color: #555; width: 100px;">Foto Driver</th>
                    <th style="padding: 12px 10px; color: #555;">Nama Driver</th>
                    <th style="padding: 12px 10px; color: #555; text-align: center; width: 110px;">Status Mobil</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($unit_driver_list)): ?>
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #888; font-style: italic;">Belum ada data unit & driver.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($unit_driver_list as $ud): ?>
                        <tr style="border-bottom: 1px solid #f1f1f1; vertical-align: middle;">
                            <!-- 1. Foto Kendaraan -->
                            <td style="padding: 10px;">
                                <?php if (!empty($ud['foto_kendaraan'])): ?>
                                    <img src="../<?= htmlspecialchars($ud['foto_kendaraan']) ?>" style="width: 130px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #eee;">
                                <?php else: ?>
                                    <div style="width: 130px; height: 80px; background: #f0f0f0; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 12px;">No Foto Mobil</div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- 2. Plat Nomor -->
                            <td style="padding: 10px; font-weight: bold; color: #1e293b; font-size: 15px;">
                                <?= htmlspecialchars($ud['plat_nomor']) ?>
                            </td>
                            
                            <!-- 3. Jenis & Unit Kerja -->
                            <td style="padding: 10px; color: #475569;">
                                <div style="font-weight: 600; color: #334155;"><?= htmlspecialchars($ud['jenis_kendaraan']) ?></div>
                                <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($ud['unit_kerja'] ?: '-') ?></div>
                            </td>
                            
                            <!-- 4. Foto Driver -->
                            <td style="padding: 10px;">
                                <?php if (!empty($ud['foto_driver'])): ?>
                                    <img src="../<?= htmlspecialchars($ud['foto_driver']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%; border: 1px solid #eee;">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 10px; text-align: center; padding: 2px;">No Image</div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- 5. Nama Driver -->
                            <td style="padding: 10px; font-weight: bold; color: #0f172a;">
                                <?= htmlspecialchars($ud['nama_driver'] ?? 'Belum Ditugaskan') ?>
                            </td>
                            
                            <!-- 6. Status Mobil -->
                            <td style="padding: 10px; text-align: center;">
                                <?php 
                                $status = $ud['status_kendaraan'];
                                $bg = '#e2e8f0'; $color = '#475569';
                                if ($status === 'Aktif') { $bg = '#d1fae5'; $color = '#065f46'; }
                                elseif ($status === 'Servis') { $bg = '#fef3c7'; $color = '#92400e'; }
                                elseif ($status === 'Rusak') { $bg = '#fee2e2'; $color = '#991b1b'; }
                                ?>
                                <span style="background: <?= $bg ?>; color: <?= $color ?>; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>