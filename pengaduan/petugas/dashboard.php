<?php require '../inc/config.php';need('petugas');top('Dashboard Petugas');cards(stats());
$r=rows(q(SELECT_C." WHERE c.status='Baru' ORDER BY c.id DESC LIMIT 8"));?>
<div class="box"><div class="d-flex justify-content-between mb-2"><h5>Laporan Baru Menunggu</h5><a class="btn btn-navy btn-sm" href="laporan.php">Semua laporan</a></div><?php table($r,'petugas');?></div><?php bottom();
