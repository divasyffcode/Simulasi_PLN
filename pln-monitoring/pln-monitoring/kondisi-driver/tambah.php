<?php
require_once __DIR__ . '/../config/database.php';
$active_menu = 'kondisi-driver';
require_once __DIR__ . '/../includes/header.php';

$error_message = '';

// Proses penyimpanan data ketika form disubmit (Tombol Tambah diklik)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_driver     = trim($_POST['nama_driver']);
    $no_sim          = trim($_POST['no_sim']);
    $jenis_sim       = trim($_POST['jenis_sim']);
    $tgl_berlaku_sim = trim($_POST['tgl_berlaku_sim']);
    $status_driver   = trim($_POST['status_driver']);

    // Validasi input sederhana
    if (empty($nama_driver) || empty($no_sim) || empty($jenis_sim) || empty($tgl_berlaku_sim) || empty($status_driver)) {
        $error_message = "Semua kolom wajib diisi!";
    } else {
        try {
            // Query untuk memasukkan data driver baru ke database
            $sql = "INSERT INTO driver (nama_driver, no_sim, jenis_sim, tgl_berlaku_sim, status_driver) 
                    VALUES (:nama, :sim, :jenis, :tgl, :status)";
            
            $stmtInsert = $pdo->prepare($sql);
            $stmtInsert->execute([
                'nama'   => $nama_driver,
                'sim'    => $no_sim,
                'jenis'  => $jenis_sim,
                'tgl'    => $tgl_berlaku_sim,
                'status' => $status_driver
            ]);

            // Jika sukses, alihkan kembali ke halaman utama driver
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "Gagal menambahkan data: " . $e->getMessage();
        }
    }
}
?>

<h1 style="font-size:24px; margin:0 0 20px 0;">Bar 3 &middot; Tambah Driver Baru</h1>

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-title" style="margin-bottom: 20px;">Form Tambah Driver</div>

    <?php if (!empty($error_message)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;">
            <?= $error_message ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" style="display: flex; flex-direction: column; gap: 15px; font-size: 14px;">
        <!-- Input Nama -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Nama Driver:</label>
            <input type="text" name="nama_driver" placeholder="Masukkan nama lengkap" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input No SIM -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Nomor SIM:</label>
            <input type="text" name="no_sim" placeholder="Contoh: 1234-5678-9012" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input Jenis SIM -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Jenis SIM:</label>
            <select name="jenis_sim" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                <option value="">-- Pilih Jenis SIM --</option>
                <option value="SIM A">SIM A</option>
                <option value="SIM B1">SIM B1</option>
                <option value="SIM B2">SIM B2</option>
                <option value="SIM C">SIM C</option>
            </select>
        </div>

        <!-- Input Tanggal Berlaku SIM -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Tanggal Berlaku SIM:</label>
            <input type="date" name="tgl_berlaku_sim" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input Status Driver -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Status Driver:</label>
            <select name="status_driver" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                <option value="Aktif">Aktif</option>
                <option value="Cuti">Cuti</option>
                <option value="Sakit">Sakit</option>
            </select>
        </div>

        <!-- Tombol Aksi -->
        <div style="margin-top: 10px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Data</button>
            <a href="index.php" style="padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; text-align: center;">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>