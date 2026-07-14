<?php
require_once __DIR__ . '/../config/database.php';

$active_menu='cetak-laporan';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">

    <div class="panel-title">
        📄 Export Laporan PDF
    </div>

    <p>
        Cetak seluruh riwayat perjalanan kendaraan dan driver dalam format PDF.
    </p>

    <a href="export_pdf.php"
       class="btn btn-primary"
       target="_blank">

       🖨 Cetak Laporan PDF

    </a>

</div>

<?php require_once __DIR__.'/../includes/footer.php'; ?>