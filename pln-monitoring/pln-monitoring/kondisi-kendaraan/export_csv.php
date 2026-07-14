<?php
require_once __DIR__ . '/../config/database.php';

$keyword = $_GET['keyword'] ?? '';
$status_filter = $_GET['status'] ?? '';

$sql = "
    SELECT k.plat_nomor, k.unit_kerja, d.nama_driver, k.status_kendaraan,
           k.tgl_berlaku_stnk, k.tgl_berlaku_kir
    FROM kendaraan k
    LEFT JOIN driver d ON d.id_driver = k.id_driver_tetap
    WHERE 1=1
";
$params = [];

if ($keyword !== '') {
    $sql .= " AND (k.plat_nomor LIKE ? OR k.unit_kerja LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($status_filter !== '') {
    $sql .= " AND k.status_kendaraan = ?";
    $params[] = $status_filter;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data_kendaraan_' . date('Ymd_His') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Plat Nomor', 'Unit Kerja', 'Driver', 'Status', 'Tgl Berlaku STNK', 'Tgl Berlaku KIR']);

foreach ($rows as $row) {
    fputcsv($output, [
        $row['plat_nomor'],
        $row['unit_kerja'],
        $row['nama_driver'] ?? '-',
        $row['status_kendaraan'],
        $row['tgl_berlaku_stnk'],
        $row['tgl_berlaku_kir'],
    ]);
}

fclose($output);
exit;
