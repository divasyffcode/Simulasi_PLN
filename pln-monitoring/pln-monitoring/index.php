<?php
session_start();

// Jika belum login, arahkan ke login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Jika sudah login, langsung masuk ke Dashboard (Data Utama)
header("Location: data-utama/index.php");
exit;
require_once __DIR__ . '/config/database.php';
$active_menu = 'dashboard'; // Mengatur menu aktif jika diperlukan oleh header
require_once __DIR__ . '/includes/header.php'; // Tambahkan baris ini untuk memuat layout atas PLN Monitoring

try {
    $queryLog = "SELECT p.*, d.nama_driver 
                 FROM perjalanan p
                 INNER JOIN driver d ON p.id_driver = d.id_driver
                 ORDER BY p.id_perjalanan DESC 
                 LIMIT 5";
    $stmtLog = $pdo->query($queryLog);
    $log_perjalanan = $stmtLog->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $log_perjalanan = [];
}
?>

<!-- KODE HTML KAMU (Tabel riwayat dan panel dari baris 17 sampai selesai tetap di sini) -->

<!-- Komponen Riwayat Perjalanan Terbaru di Dashboard -->
<div class="panel" style="margin-top: 25px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 2px solid #f4f5f7; padding-bottom: 10px;">
        <h3 style="margin: 0; font-size: 18px; color: #333; font-weight: bold;">⏱️ Monitor Perjalanan Terbaru</h3>
        <a href="kegiatan-operasional/index.php" style="font-size: 13px; color: #007bff; text-decoration: none; font-weight: bold;">Lihat Semua &rarr;</a>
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
                            <td style="padding: 12px 10px; color: #666; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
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
                        <td colspan="5" style="padding: 20px; text-align: center; color: #888; font-style: italic;">Belum ada log perjalanan hari ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>