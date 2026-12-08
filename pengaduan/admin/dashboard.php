<?php require '../inc/config.php';need('admin');top('Dashboard Admin');cards(stats());
$u=array_column(rows(q("SELECT role,COUNT(*) n FROM users GROUP BY role")),'n','role');
$k=rows(q("SELECT k.nama_kategori,COUNT(c.id) n FROM categories k LEFT JOIN complaints c ON c.category_id=k.id GROUP BY k.id ORDER BY k.id"));?>
<div class="row g-3"><div class="col-lg-6"><div class="box"><h6>Pengguna</h6><p class="mb-0">Pelapor: <b><?=$u['pelapor']??0?></b> &middot; Petugas: <b><?=$u['petugas']??0?></b> &middot; Admin: <b><?=$u['admin']??0?></b></p></div></div>
<div class="col-lg-6"><div class="box"><h6>Laporan per kategori</h6><?php foreach($k as $x)echo '<div class="d-flex justify-content-between border-bottom py-1"><span>'.e($x['nama_kategori']).'</span><b>'.$x['n'].'</b></div>';?></div></div></div><?php bottom();
