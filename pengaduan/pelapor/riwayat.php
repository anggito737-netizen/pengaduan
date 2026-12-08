<?php require '../inc/config.php';need('pelapor');top('Riwayat Pengaduan');
$r=rows(q(SELECT_C." WHERE c.user_id=? ORDER BY c.id DESC",'i',$_SESSION['u']['id']));?>
<div class="box"><?php table($r,'pelapor');?></div><?php bottom();
