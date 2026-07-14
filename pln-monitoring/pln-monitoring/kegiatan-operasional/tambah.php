<?php
require_once __DIR__ . '/../config/database.php';
$active_menu = 'kegiatan-operasional';
require_once __DIR__ . '/../includes/header.php';

$error_message = '';

// Ambil data driver aktif dari database untuk pilihan dropdown secara dinamis
try {
    $stmtDriver = $pdo->query("SELECT id_driver, nama_driver FROM driver WHERE status_driver = 'Aktif' ORDER BY nama_driver ASC");
    $list_driver = $stmtDriver->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $list_driver = [];
}

// Proses penyimpanan data ketika form disubmit (Tombol Simpan Log diklik)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_driver     = trim($_POST['nama_driver']); // Menyimpan teks nama driver sesuai kolom tabel
    $tipe_kendaraan  = trim($_POST['tipe_kendaraan']);
    $rute_perjalanan = trim($_POST['rute_perjalanan']);
    $jam_berangkat   = trim($_POST['jam_berangkat']);
    $jam_selesai     = trim($_POST['jam_selesai']);
    $catatan         = trim($_POST['catatan']);

    // Validasi input wajib
    if (empty($nama_driver) || empty($tipe_kendaraan) || empty($rute_perjalanan) || empty($jam_berangkat) || empty($jam_selesai)) {
        $error_message = "Semua kolom wajib diisi, kecuali catatan!";
    } else {
        try {
            // Query SQL disesuaikan dengan struktur tabel perjalanan (nama_driver)
            $sql = "INSERT INTO perjalanan (nama_driver, tipe_kendaraan, rute_perjalanan, jam_berangkat, jam_selesai, catatan) 
                    VALUES (:nama_driver, :tipe_kendaraan, :rute_perjalanan, :jam_berangkat, :jam_selesai, :catatan)";
            
            $stmtInsert = $pdo->prepare($sql);
            $stmtInsert->execute([
                'nama_driver'     => $nama_driver,
                'tipe_kendaraan'  => $tipe_kendaraan,
                'rute_perjalanan' => $rute_perjalanan,
                'jam_berangkat'   => $jam_berangkat,
                'jam_selesai'     => $jam_selesai,
                'catatan'         => $catatan
            ]);

            // Jika sukses, alihkan kembali ke halaman utama Kegiatan Operasional
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan log perjalanan: " . $e->getMessage();
        }
    }
}
?>

<h1 style="font-size:24px; margin:0 0 20px 0;">Bar 4 &middot; Tambah Aktivitas Perjalanan</h1>

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-title" style="margin-bottom: 20px;">Form Kegiatan Operasional</div>

    <?php if (!empty($error_message)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;">
            <?= $error_message ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" style="display: flex; flex-direction: column; gap: 15px; font-size: 14px;">
        
        <!-- Dropdown Nama Driver (Value langsung teks nama_driver) -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Nama Driver:</label>
            <select name="nama_driver" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; background-color: #fff;" required>
                <option value="">-- Pilih Driver --</option>
                <?php foreach ($list_driver as $drv): ?>
                    <option value="<?= htmlspecialchars($drv['nama_driver']) ?>"><?= htmlspecialchars($drv['nama_driver']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Input Tipe Kendaraan -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Tipe Kendaraan:</label>
            <input type="text" name="tipe_kendaraan" placeholder="Contoh: Toyota Avanza, Mitsubishi Triton, dll." style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input Rute Perjalanan -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Rute Perjalanan:</label>
            <input type="text" name="rute_perjalanan" placeholder="Contoh: Kantor Wilayah -> GI Boom Baru (PP)" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input Jam Berangkat & Selesai -->
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 200px;">
                <label style="font-weight: bold;">Jam Berangkat:</label>
                <input type="datetime-local" name="jam_berangkat" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 200px;">
                <label style="font-weight: bold;">Jam Selesai / Kembali:</label>
                <input type="datetime-local" name="jam_selesai" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
            </div>
        </div>

        <!-- Input Catatan -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Catatan / Keterangan:</label>
            <textarea name="catatan" rows="3" placeholder="Masukkan catatan opsional (misal: Tujuan pemeliharaan gardu, dll.)" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; resize: vertical; font-family: inherit;"></textarea>
        </div>

        <!-- Tombol Aksi -->
        <div style="margin-top: 10px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Log</button>
            <a href="index.php" style="padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; text-align: center;">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>