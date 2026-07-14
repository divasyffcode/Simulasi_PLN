<?php
require_once __DIR__ . '/../config/database.php';

$active_menu = 'kondisi-kendaraan';
$alert = null;

// Mengamankan penanganan alert session agar tidak bentrok dengan header.php
if (isset($_SESSION['alert_kendaraan'])) {
    $alert = $_SESSION['alert_kendaraan'];
    unset($_SESSION['alert_kendaraan']);
}

// ================================
// PROSES TAMBAH DATA KENDARAAN
// ================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_kendaraan'])) {
    $plat_nomor      = trim($_POST['plat_nomor']);
    $jenis_kendaraan = trim($_POST['jenis_kendaraan']);
    $unit_kerja      = trim($_POST['unit_kerja']);
    $status          = $_POST['status_kendaraan'];
    $tgl_stnk        = $_POST['tgl_berlaku_stnk'] ?: null;
    $tgl_kir         = $_POST['tgl_berlaku_kir'] ?: null;
    $id_driver       = $_POST['id_driver'] ?: null;

    // Upload Foto Kendaraan
    $foto_path = null;
    if (!empty($_FILES['foto_kendaraan']['name'])) {
        $ext      = pathinfo($_FILES['foto_kendaraan']['name'], PATHINFO_EXTENSION);
        $filename = 'foto_v_' . time() . '.' . $ext;
        $target   = __DIR__ . '/../uploads/kendaraan/' . $filename;
        if (!is_dir(__DIR__ . '/../uploads/kendaraan/')) {
            mkdir(__DIR__ . '/../uploads/kendaraan/', 0777, true);
        }
        if (move_uploaded_file($_FILES['foto_kendaraan']['tmp_name'], $target)) {
            $foto_path = 'uploads/kendaraan/' . $filename;
        }
    }

    // Upload Dokumen STNK
    $dokumen_path = null;
    if (!empty($_FILES['dokumen']['name'])) {
        $ext          = pathinfo($_FILES['dokumen']['name'], PATHINFO_EXTENSION);
        $filename     = 'doc_' . time() . '.' . $ext;
        $target       = __DIR__ . '/../uploads/kendaraan/' . $filename;
        if (move_uploaded_file($_FILES['dokumen']['tmp_name'], $target)) {
            $dokumen_path = 'uploads/kendaraan/' . $filename;
        }
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO kendaraan
                (plat_nomor, foto_kendaraan, jenis_kendaraan, unit_kerja, status_kendaraan,
                 tgl_berlaku_stnk, tgl_berlaku_kir, id_driver_tetap, dokumen_stnk)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $plat_nomor, $foto_path, $jenis_kendaraan, $unit_kerja, $status,
            $tgl_stnk, $tgl_kir, $id_driver, $dokumen_path
        ]);
        
        $_SESSION['alert_kendaraan'] = ['type' => 'success', 'msg' => 'Data kendaraan berhasil disimpan.'];
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $alert = ['type' => 'error', 'msg' => 'Gagal menyimpan data: ' . $e->getMessage()];
    }
}

// Include header setelah semua logika header/redirect selesai dilakukan
require_once __DIR__ . '/../includes/header.php';

// Ambil list driver untuk form dropdown
$driverList = $pdo->query("SELECT id_driver, nama_driver FROM driver ORDER BY nama_driver ASC")->fetchAll();

// ================================
// AMBIL DATA UTAMA UNTUK TABEL (SINKRONISASI KENDARAAN + DRIVER)
// ================================
$keyword = $_GET['keyword'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Query menarik data Kendaraan sekaligus Foto dan Nama Drivernya
$sql = "
    SELECT 
        k.*, 
        d.nama_driver, 
        d.foto_driver 
    FROM kendaraan k
    LEFT JOIN driver d ON d.id_driver = k.id_driver_tetap
    WHERE 1=1
";
$params = [];

if ($keyword !== '') {
    $sql .= " AND (k.plat_nomor LIKE ? OR k.unit_kerja LIKE ? OR d.nama_driver LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

if ($status_filter !== '') {
    $sql .= " AND k.status_kendaraan = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY k.plat_nomor ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$kendaraanList = $stmt->fetchAll();
?>

<!-- Tampilan Alert -->
<?php if ($alert): ?>
    <div style="padding: 12px; margin-bottom: 20px; border-radius: 4px; background: <?= $alert['type'] === 'success' ? '#d4edda; color: #155724;' : '#f8d7da; color: #721c24;' ?>">
        <?= htmlspecialchars($alert['msg']) ?>
    </div>
<?php endif; ?>

<!-- Form Tambah Kendaraan -->
<div class="panel" style="background:#fff; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 4px rgba(0,0,0,0.05);">
    <div style="font-weight:bold; font-size:16px; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;">+ Tambah Data Kendaraan</div>
    <form method="POST" enctype="multipart/form-data" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px;">
        <div class="form-group"><label>Plat Nomor</label><input type="text" name="plat_nomor" placeholder="BG 1234 AAF" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;"></div>
        <div class="form-group"><label>Foto Kendaraan</label><input type="file" name="foto_kendaraan" accept=".jpg,.jpeg,.png" style="width:100%;"></div>
        <div class="form-group">
            <label>Jenis Kendaraan</label>
            <select name="jenis_kendaraan" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                <option value="Mobil Dinas">Mobil Dinas</option>
                <option value="Pickup">Pickup</option>
                <option value="Truk">Truk</option>
                <option value="Motor Dinas">Motor Dinas</option>
            </select>
        </div>
        <div class="form-group">
            <label>Unit Kerja</label>
            <select name="unit_kerja" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                <option value="Rayon Palembang">Rayon Palembang</option>
                <option value="Rayon Jambi">Rayon Jambi</option>
                <option value="Rayon Bengkulu">Rayon Bengkulu</option>
            </select>
        </div>
        <div class="form-group">
            <label>Status Kendaraan</label>
            <select name="status_kendaraan" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                <option value="Aktif">Aktif</option>
                <option value="Servis">Servis</option>
                <option value="Rusak">Rusak</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>
        <div class="form-group"><label>Masa Berlaku STNK</label><input type="date" name="tgl_berlaku_stnk" style="width:100%; padding:6px; border:1px solid #ccc; border-radius:4px;"></div>
        <div class="form-group"><label>Masa Berlaku KIR</label><input type="date" name="tgl_berlaku_kir" style="width:100%; padding:6px; border:1px solid #ccc; border-radius:4px;"></div>
        <div class="form-group">
            <label>Driver Ditugaskan</label>
            <select name="id_driver" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                <option value="">-- Pilih Driver --</option>
                <?php foreach ($driverList as $d): ?>
                    <option value="<?= $d['id_driver'] ?>"><?= htmlspecialchars($d['nama_driver']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Upload Dokumen</label><input type="file" name="dokumen" accept=".pdf,.png,.jpg,.jpeg" style="width:100%;"></div>
        <div style="grid-column: 1 / -1; margin-top:10px;"><button type="submit" name="simpan_kendaraan" style="padding:10px 20px; background:#212529; color:#fff; border:none; border-radius:4px; cursor:pointer;">Simpan Kendaraan</button></div>
    </form>
</div>

<!-- Tampilan Tabel Data Utama -->
<div class="panel" style="background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 4px rgba(0,0,0,0.05); overflow-x:auto;">
    <div style="font-weight:bold; font-size:16px; margin-bottom:15px;">Daftar Kontrol Armada & Driver</div>
    <table style="width:100%; border-collapse:collapse; min-width:850px;">
        <thead>
            <tr style="background:#f8f9fa; border-bottom:2px solid #dee2e6; text-align:left;">
                <th style="padding:12px; width:120px;">Plat Nomor</th>
                <th style="padding:12px; width:180px;">Foto Mobil</th>
                <th style="padding:12px; width:130px;">Opsi Unit (Jenis)</th>
                <th style="padding:12px; width:100px;">Status</th>
                <th style="padding:12px; width:180px;">Foto Driver</th>
                <th style="padding:12px; width:150px;">Nama Driver</th>
                <th style="padding:12px; width:100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($kendaraanList)): ?>
                <tr><td colspan="7" style="text-align:center; padding:20px; color:#999;">Tidak ada data armada ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach ($kendaraanList as $row): ?>
                <tr style="border-bottom:1px solid #dee2e6; vertical-align: middle;">
                    <td style="padding:12px; font-weight:bold;"><?= htmlspecialchars($row['plat_nomor']) ?></td>
                    <td style="padding:12px;">
                        <?php if (!empty($row['foto_kendaraan'])): ?>
                            <img src="/pln-monitoring/<?= htmlspecialchars($row['foto_kendaraan']) ?>" style="width:140px; height:85px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                        <?php else: ?>
                            <div style="width:140px; height:85px; background:#f0f0f0; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#aaa; font-size:11px;">Tidak Ada Foto</div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px; color:#555;"><?= htmlspecialchars($row['jenis_kendaraan']) ?></td>
                    <td style="padding:12px;"><span style="padding:4px 8px; border-radius:4px; font-size:12px; font-weight:bold; background:<?= $row['status_kendaraan'] === 'Aktif' ? '#d4edda;color:#155724;' : '#f8d7da;color:#721c24;' ?>"><?= htmlspecialchars($row['status_kendaraan']) ?></span></td>
                    
                    <!-- SINKRONISASI FOTO DRIVER -->
                    <td style="padding:12px;">
                        <?php if (!empty($row['foto_driver'])): ?>
                            <img src="/pln-monitoring/<?= htmlspecialchars($row['foto_driver']) ?>" style="width:70px; height:85px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
                        <?php else: ?>
                            <div style="width:70px; height:85px; background:#f0f0f0; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#aaa; font-size:11px; text-align:center;">No Profile</div>
                        <?php endif; ?>
                    </td>
                    
                    <td style="padding:12px; font-weight:500;"><?= htmlspecialchars($row['nama_driver'] ?? 'Belum Ditugaskan') ?></td>
                    <td style="padding:12px;">
                        <a href="edit.php?id=<?= $row['id_kendaraan'] ?>" style="color:#007bff; text-decoration:none; font-weight:bold;">Edit</a> | 
                        <a href="hapus.php?id=<?= $row['id_kendaraan'] ?>" onclick="return confirm('Hapus armada ini?')" style="color:#dc3545; text-decoration:none;">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>