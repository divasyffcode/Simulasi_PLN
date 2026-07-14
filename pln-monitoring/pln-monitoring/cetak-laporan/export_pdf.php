<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

// Ambil data perjalanan
$sql = "
SELECT
    p.*,
    d.nama_driver
FROM perjalanan p
INNER JOIN driver d
ON p.id_driver = d.id_driver
ORDER BY p.id_perjalanan DESC
";

$stmt = $pdo->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===================== HTML =====================

$html = '

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:11px;
}

h2{
    text-align:center;
    margin-bottom:0;
}

h4{
    text-align:center;
    margin-top:3px;
    margin-bottom:20px;
    font-weight:normal;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0d47a1;
    color:white;
    border:1px solid #000;
    padding:8px;
}

td{
    border:1px solid #999;
    padding:7px;
}

.footer{
    margin-top:30px;
    text-align:right;
}

</style>

<h2>PT PLN (Persero)</h2>

<h4>
Unit Induk Distribusi Sumatera Selatan, Jambi dan Bengkulu (UID S2JB)
<br>
LAPORAN RIWAYAT PERJALANAN KENDARAAN
</h4>

<table>

<tr>

<th>No</th>

<th>Nama Driver</th>

<th>Tipe Kendaraan</th>

<th>Rute Perjalanan</th>

<th>Jam Berangkat</th>

<th>Jam Selesai</th>

<th>Catatan</th>

</tr>

';

$no=1;

foreach($data as $row){

$html.="

<tr>

<td align='center'>$no</td>

<td>{$row['nama_driver']}</td>

<td>{$row['tipe_kendaraan']}</td>

<td>{$row['rute_perjalanan']}</td>

<td>".date('d-m-Y H:i',strtotime($row['jam_berangkat']))."</td>

<td>".date('d-m-Y H:i',strtotime($row['jam_selesai']))."</td>

<td>{$row['catatan']}</td>

</tr>

";

$no++;

}

$html.="

</table>

<div class='footer'>

Dicetak :
".date('d F Y H:i')." WIB

</div>

";

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','landscape');

$dompdf->render();

$dompdf->stream(
"Laporan_Riwayat_Perjalanan.pdf",
[
"Attachment"=>false
]
);