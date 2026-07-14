<?php
require_once __DIR__ . '/../config/database.php';
$active_menu = 'kondisi-kendaraan';
require_once __DIR__ . '/../includes/header.php';

// 1. Ambil ID kendaraan dari URL
$id_kendaraan = isset($_GET['id']) ? $_GET['id'] : '';
if (empty($id_kendaraan)) {
    header("Location: index.php");
    exit;
}

// 2. Ambil data kendaraan lama dari database
$stmt = $pdo->prepare("SELECT * FROM kendaraan WHERE id_kendaraan = :id");
$stmt->execute(['id' => $id_kendaraan]);
$kendaraan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kendaraan) {
    echo "<div class='panel'><p style='color:red;'>Data kendaraan tidak ditemukan!</p><a href='index.php'>Kembali</a></div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// =========================================================================
// OPSI DETEKSI DINAMIS: Menentukan nama kolom foto asli di database Anda
// =========================================================================
$kolom_foto_asli = '';
$kemungkinan_nama_kolom = ['foto_unit', 'gambar', 'foto_kendaraan', 'foto'];

foreach ($kemungkinan_nama_kolom as $kunci) {
    if (array_key_exists($kunci, $kendaraan)) {
        $kolom_foto_asli = $kunci;
        break; // Kolom ditemukan!
    }
}
// =========================================================================

// 3. Ambil daftar driver untuk dropdown pilihan driver
$stmtDriver = $pdo->query("SELECT id_driver, nama_driver FROM driver WHERE status_driver = 'Aktif' ORDER BY nama_driver ASC");
$list_driver = $stmtDriver->fetchAll(PDO::FETCH_ASSOC);

$error_message = '';

// 4. Proses update data ketika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plat_nomor       = trim($_POST['plat_nomor']);
    $jenis_kendaraan  = trim($_POST['jenis_kendaraan']);
    $unit_kerja       = trim($_POST['unit_kerja']);
    $status_kendaraan = trim($_POST['status_kendaraan']);
    $tgl_berlaku_stnk = trim($_POST['tgl_berlaku_stnk']);
    $tgl_berlaku_kir  = trim($_POST['tgl_berlaku_kir']);
    $id_driver_tetap  = !empty($_POST['id_driver_tetap']) ? $_POST['id_driver_tetap'] : null;

    // Membaca path foto lama dari database (jika kolom foto terdeteksi)
    $foto_path = (!empty($kolom_foto_asli) && isset($kendaraan[$kolom_foto_asli])) ? $kendaraan[$kolom_foto_asli] : ''; 
    
    // Proses upload jika user memilih file foto baru
    if (!empty($_FILES['foto_kendaraan']['name'])) {
        $ext      = pathinfo($_FILES['foto_kendaraan']['name'], PATHINFO_EXTENSION);
        $filename = 'foto_' . time() . '.' . $ext;
        $target   = __DIR__ . '/../uploads/kendaraan/' . $filename;
        
        // Buat folder uploads jika belum ada
        if (!is_dir(__DIR__ . '/../uploads/kendaraan/')) {
            mkdir(__DIR__ . '/../uploads/kendaraan/', 0777, true);
        }

        if (move_uploaded_file($_FILES['foto_kendaraan']['tmp_name'], $target)) {
            $foto_path = 'uploads/kendaraan/' . $filename;
        }
    }

    if (empty($plat_nomor) || empty($jenis_kendaraan) || empty($unit_kerja) || empty($status_kendaraan)) {
        $error_message = "Kolom utama wajib diisi!";
    } else {
        try {
            // Susun query dasar
            $sql = "UPDATE kendaraan SET 
                        plat_nomor = :plat,
                        jenis_kendaraan = :jenis, 
                        unit_kerja = :unit, 
                        status_kendaraan = :status, 
                        tgl_berlaku_stnk = :stnk, 
                        tgl_berlaku_kir = :kir, 
                        id_driver_tetap = :driver";
            
            // Masukkan update kolom foto secara otomatis jika kolomnya valid ada di database
            if (!empty($kolom_foto_asli)) {
                $sql .= ", {$kolom_foto_asli} = :foto";
            }
            
            $sql .= " WHERE id_kendaraan = :id";
            
            $stmtUpdate = $pdo->prepare($sql);
            
            // Siapkan parameter binding data
            $params = [
                'plat'    => $plat_nomor,
                'jenis'   => $jenis_kendaraan,
                'unit'    => $unit_kerja,
                'status'  => $status_kendaraan,
                'stnk'    => $tgl_berlaku_stnk,
                'kir'     => $tgl_berlaku_kir,
                'driver'  => $id_driver_tetap,
                'id'      => $id_kendaraan
            ];
            
            if (!empty($kolom_foto_asli)) {
                $params['foto'] = $foto_path;
            }
            
            $stmtUpdate->execute($params);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error_message = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}
?>

<h1 style="font-size:24px; margin:0 0 20px 0;">Edit Data Kendaraan</h1>

<div class="panel" style="max-width: 700px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <div class="panel-title" style="margin-bottom: 20px; font-weight: bold; font-size: 18px;">Form Edit Kendaraan</div>

    <?php if (!empty($error_message)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;">
            <?= $error_message ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px; font-size: 14px;">
        <div style="display: flex; gap: 15px;">
            <!-- Plat Nomor -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Plat Nomor:</label>
                <input type="text" name="plat_nomor" value="<?= htmlspecialchars($kendaraan['plat_nomor']) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
            </div>
            <!-- Jenis Kendaraan -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Jenis Kendaraan:</label>
                <select name="jenis_kendaraan" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                    <option value="Mobil Dinas" <?= $kendaraan['jenis_kendaraan'] === 'Mobil Dinas' ? 'selected' : '' ?>>Mobil Dinas</option>
                    <option value="Pickup" <?= $kendaraan['jenis_kendaraan'] === 'Pickup' ? 'selected' : '' ?>>Pickup</option>
                    <option value="Truk" <?= $kendaraan['jenis_kendaraan'] === 'Truk' ? 'selected' : '' ?>>Truk</option>
                </select>
            </div>
        </div>

        <!-- Bagian Upload Foto Kendaraan -->
        <div style="display: flex; gap: 15px; align-items: flex-end;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: bold;">Foto saat ini:</label>
                <?php 
                $path_gambar = (!empty($kolom_foto_asli)) ? $kendaraan[$kolom_foto_asli] : '';
                if (!empty($path_gambar)): 
                ?>
                    <img src="../<?= htmlspecialchars($path_gambar) ?>" alt="Foto kendaraan" style="width:120px; height:90px; object-fit:cover; border-radius:6px; border:1px solid #ccc;">
                <?php else: ?>
                    <div style="width:120px; height:90px; background:#eee; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:12px; color:#999;">Belum ada foto</div>
                <?php endif; ?>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Ganti foto (opsional):</label>
                <input type="file" name="foto_kendaraan" accept=".jpg,.jpeg,.png" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
        </div>

        <div style="display: flex; gap: 15px;">
            <!-- Unit Kerja -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Unit Kerja:</label>
                <select name="unit_kerja" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                    <option value="Rayon Palembang" <?= $kendaraan['unit_kerja'] === 'Rayon Palembang' ? 'selected' : '' ?>>Rayon Palembang</option>
                    <option value="Rayon Jambi" <?= $kendaraan['unit_kerja'] === 'Rayon Jambi' ? 'selected' : '' ?>>Rayon Jambi</option>
                    <option value="Rayon Bengkulu" <?= $kendaraan['unit_kerja'] === 'Rayon Bengkulu' ? 'selected' : '' ?>>Rayon Bengkulu</option>
                </select>
            </div>
            <!-- Status Kendaraan -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Status Kendaraan:</label>
                <select name="status_kendaraan" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;" required>
                    <option value="Aktif" <?= $kendaraan['status_kendaraan'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Servis" <?= $kendaraan['status_kendaraan'] === 'Servis' ? 'selected' : '' ?>>Servis</option>
                    <option value="Rusak" <?= $kendaraan['status_kendaraan'] === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                    <option value="Nonaktif" <?= $kendaraan['status_kendaraan'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 15px;">
            <!-- Masa Berlaku STNK -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Masa Berlaku STNK:</label>
                <input type="date" name="tgl_berlaku_stnk" value="<?= htmlspecialchars($kendaraan['tgl_berlaku_stnk']) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <!-- Masa Berlaku KIR -->
            <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                <label style="font-weight: bold;">Masa Berlaku KIR:</label>
                <input type="date" name="tgl_berlaku_kir" value="<?= htmlspecialchars($kendaraan['tgl_berlaku_kir']) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
        </div>

        <!-- Driver Ditugaskan -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-weight: bold;">Driver Ditugaskan:</label>
            <select name="id_driver_tetap" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; background: #fff;">
                <option value="">-- Tanpa Driver Tetap --</option>
                <?php foreach ($list_driver as $drv): ?>
                    <option value="<?= $drv['id_driver'] ?>" <?= $kendaraan['id_driver_tetap'] == $drv['id_driver'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($drv['nama_driver']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Tombol Aksi -->
        <div style="margin-top: 10px; display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 20px; background: #212529; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Perubahan</button>
            <a href="index.php" style="padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; text-align: center;">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>