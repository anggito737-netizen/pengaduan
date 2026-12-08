<?php require '../inc/config.php';need('pelapor');top('Dashboard Pelapor');
cards(stats($_SESSION['u']['id']));
$r=rows(q(SELECT_C." WHERE c.user_id=? ORDER BY c.id DESC LIMIT 5",'i',$_SESSION['u']['id']));?>
<div class="box"><div class="d-flex justify-content-between mb-2"><h5>Laporan Terbaru</h5><a class="btn btn-navy btn-sm" href="buat.php"><i class="bi bi-plus-lg"></i> Buat Laporan</a></div><?php table($r,'pelapor');?></div>
<?php bottom();
