<?php
require_once __DIR__ . '/../config/database.php';
$active_menu = 'kondisi-driver';
require_once __DIR__ . '/../includes/header.php';

// 1. Ambil data lama berdasarkan ID yang dikirim melalui URL
$id_driver = isset($_GET['id']) ? $_GET['id'] : '';
if (empty($id_driver)) {
    header("Location: index.php");
    exit;
}

// Ambil data driver dari database untuk ditampilkan di form
$stmt = $pdo->prepare("SELECT * FROM driver WHERE id_driver = :id");
$stmt->execute(['id' => $id_driver]);
$driver = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$driver) {
    echo "<div class='panel'><p style='color:red;'>Data driver tidak ditemukan!</p><a href='index.php'>Kembali</a></div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// 2. Proses update data ketika form disubmit (Tombol Simpan diklik)
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_driver     = trim($_POST['nama_driver']);
    $no_sim          = trim($_POST['no_sim']);
    $jenis_sim       = trim($_POST['jenis_sim']);
    $tgl_berlaku_sim = trim($_POST['tgl_berlaku_sim']);
    $status_driver   = trim($_POST['status_driver']);
    
    // Gunakan foto lama sebagai default jika tidak mengunggah foto baru
    // Sesuaikan nama kolom ini dengan nama kolom fotomu di database (contoh memakai 'dokumen_sim')
    $nama_file_foto = $driver['dokumen_sim']; 

    // Validasi input sederhana
    if (empty($nama_driver) || empty($no_sim) || empty($jenis_sim) || empty($tgl_berlaku_sim) || empty($status_driver)) {
        $error_message = "Semua kolom wajib diisi!";
    } else {
        
        // --- LOGIKA PROSES UPLOAD FOTO DRIVER ---
        if (isset($_FILES['foto_driver']) && $_FILES['foto_driver']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['foto_driver']['tmp_name'];
            $file_name = $_FILES['foto_driver']['name'];
            $file_size = $_FILES['foto_driver']['size'];
            
            // Ambil ekstensi file
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];

            // Validasi tipe ekstensi file
            if (!in_array($file_ext, $ekstensi_diizinkan)) {
                $error_message = "Format file tidak valid! Hanya diperbolehkan format JPG, JPEG, dan PNG.";
            } 
            // Validasi ukuran file (Maksimal 2MB)
            elseif ($file_size > 2 * 1024 * 1024) {
                $error_message = "Ukuran file terlalu besar! Maksimal kapasitas file adalah 2MB.";
            } 
            else {
                // Tentukan lokasi direktori penyimpanan file
                $target_dir = __DIR__ . '/../uploads/';
                
                // Jika folder belum ada, buat foldernya otomatis
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }

                // Buat nama file unik baru agar tidak menimpa file lama berhala sama
                $nama_file_foto = 'driver_' . time() . '_' . uniqid() . '.' . $file_ext;
                $target_file   = $target_dir . $nama_file_foto;

                // Pindahkan file dari temporary ke folder upload
                if (!move_uploaded_file($file_tmp, $target_file)) {
                    $error_message = "Gagal mengunggah foto ke server.";
                } else {
                    // Hapus foto lama dari server jika ada file fisik lamanya dan bukan file kosong
                    if (!empty($driver['dokumen_sim']) && file_exists($target_dir . $driver['dokumen_sim'])) {
                        unlink($target_dir . $driver['dokumen_sim']);
                    }
                }
            }
        }

        // Jika tidak ada error pada proses upload, jalankan query update ke database
        if (empty($error_message)) {
            try {
                // Tambahkan perubahan kolom dokumen_sim di query SQL
                $sql = "UPDATE driver SET 
                            nama_driver = :nama, 
                            no_sim = :sim, 
                            jenis_sim = :jenis, 
                            tgl_berlaku_sim = :tgl, 
                            status_driver = :status,
                            dokumen_sim = :foto 
                        WHERE id_driver = :id";
                
                $stmtUpdate = $pdo->prepare($sql);
                $stmtUpdate->execute([
                    'nama'   => $nama_driver,
                    'sim'    => $no_sim,
                    'jenis'  => $jenis_sim,
                    'tgl'    => $tgl_berlaku_sim,
                    'status' => $status_driver,
                    'foto'   => $nama_file_foto,
                    'id'     => $id_driver
                ]);

                header("Location: index.php");
                exit;

            } catch (PDOException $e) {
                $error_message = "Gagal memperbarui data: " . $e->getMessage();
            }
        }
    }
}
?>

<h1 style="font-size:24px; margin:0 0 20px 0;">Bar 3 &middot; Edit Kondisi Driver</h1>

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-title" style="margin-bottom: 20px;">Form Edit Driver</div>

    <?php if (!empty($error_message)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;">
            <?= $error_message ?>
        </div>
    <?php endif; ?>

    <!-- WAJIB MENAMBAHKAN enctype="multipart/form-data" UNTUK PROSES UPLOAD FILE -->
    <form method="POST" action="" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px; font-size: 14px;">
        <!-- Input Nama -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Nama Driver:</label>
            <input type="text" name="nama_driver" value="<?= htmlspecialchars($driver['nama_driver']) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input No SIM -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Nomor SIM:</label>
            <input type="text" name="no_sim" value="<?= htmlspecialchars($driver['no_sim']) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input Jenis SIM -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Jenis SIM:</label>
            <select name="jenis_sim" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                <option value="SIM A" <?= $driver['jenis_sim'] === 'SIM A' ? 'selected' : '' ?>>SIM A</option>
                <option value="SIM B1" <?= $driver['jenis_sim'] === 'SIM B1' ? 'selected' : '' ?>>SIM B1</option>
                <option value="SIM B2" <?= $driver['jenis_sim'] === 'SIM B2' ? 'selected' : '' ?>>SIM B2</option>
                <option value="SIM C" <?= $driver['jenis_sim'] === 'SIM C' ? 'selected' : '' ?>>SIM C</option>
            </select>
        </div>

        <!-- Input Tanggal Berlaku SIM -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Tanggal Berlaku SIM:</label>
            <input type="date" name="tgl_berlaku_sim" value="<?= htmlspecialchars($driver['tgl_berlaku_sim']) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <!-- Input Status Driver -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Status Driver:</label>
            <select name="status_driver" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                <option value="Aktif" <?= $driver['status_driver'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Cuti" <?= $driver['status_driver'] === 'Cuti' ? 'selected' : '' ?>>Cuti</option>
                <option value="Sakit" <?= $driver['status_driver'] === 'Sakit' ? 'selected' : '' ?>>Sakit</option>
            </select>
        </div>

        <!-- Komponen Upload Foto Baru beserta Preview Foto Lama -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Foto Driver / Dokumen SIM:</label>
            
            <?php if (!empty($driver['dokumen_sim']) && file_exists(__DIR__ . '/../uploads/' . $driver['dokumen_sim'])): ?>
                <div style="margin-bottom: 8px;">
                    <span style="font-size: 12px; color: #666; display: block; margin-bottom: 4px;">Foto Saat Ini:</span>
                    <img src="../uploads/<?= htmlspecialchars($driver['dokumen_sim']) ?>" alt="Foto Driver" style="max-width: 120px; max-height: 150px; border-radius: 4px; border: 1px solid #ddd; object-fit: cover;">
                </div>
            <?php endif; ?>
            
            <input type="file" name="foto_driver" accept="image/png, image/jpeg, image/jpg" style="padding: 6px; border: 1px solid #ccc; border-radius: 4px; background-color: #fff;">
            <small style="color: #666; font-style: italic; margin-top: 2px;">Format diperbolehkan: JPG, JPEG, PNG. Maksimal ukuran file 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
        </div>

        <!-- Tombol Aksi -->
        <div style="margin-top: 10px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Perubahan</button>
            <a href="index.php" style="padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; text-align: center;">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>