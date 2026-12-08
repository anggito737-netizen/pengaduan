<?php require 'inc/config.php';need();
$u=$_SESSION['u'];$id=(int)($_GET['id']??0);
$c=one(q(SELECT_C." WHERE c.id=?",'i',$id));
if(!$c||($u['role']=='pelapor'&&$c['user_id']!=$u['id'])){http_response_code(403);exit('<h3 style="font-family:sans-serif;padding:2rem">Laporan tidak ditemukan atau bukan milik Anda. <a href="'.BASE.'/">Kembali</a></h3>');}
if($_SERVER['REQUEST_METHOD']=='POST'&&$u['role']!='pelapor'){
  $st=$_POST['status']??'';$tg=trim($_POST['tanggapan']??'');
  if(!in_array($st,['Baru','Diproses','Selesai'])||strlen($tg)>1000)flash('Input tidak valid.','danger');
  else{q("UPDATE complaints SET status=? WHERE id=?",'si',$st,$id);q("INSERT INTO responses(complaint_id,user_id,status,tanggapan) VALUES(?,?,?,?)",'iiss',$id,$u['id'],$st,$tg);logit("Mengubah status {$c['nomor_pengaduan']} menjadi $st");flash('Status dan tanggapan disimpan.');}
  go("detail.php?id=$id");
}
$resp=rows(q("SELECT r.*,u.nama FROM responses r JOIN users u ON u.id=r.user_id WHERE complaint_id=? ORDER BY r.id DESC",'i',$id));
top('Detail Pengaduan');?>
<div class="row g-3"><div class="col-lg-7"><div class="box"><div class="d-flex justify-content-between"><h5><?=e($c['judul'])?></h5><?=badge($c['status'])?></div>
<p class="text-muted small"><?=e($c['nomor_pengaduan'])?> &middot; <?=date('d/m/Y H:i',strtotime($c['tanggal']))?></p>
<dl class="row mb-2"><dt class="col-4">Pelapor</dt><dd class="col-8"><?=e($c['nama'])?> (<?=e($c['jenis_pelapor'])?>)</dd><dt class="col-4">Kategori</dt><dd class="col-8"><?=e($c['nama_kategori'])?></dd><dt class="col-4">Lokasi</dt><dd class="col-8"><?=e($c['lokasi'])?></dd></dl>
<p style="white-space:pre-line"><?=e($c['isi'])?></p>
<?php if($c['foto'])echo '<img src="'.BASE.'/uploads/'.e($c['foto']).'" class="img-fluid rounded" alt="Foto bukti">';?>
<div class="mt-3"><a class="btn btn-outline-secondary btn-sm" href="javascript:history.back()">Kembali</a></div></div></div>
<div class="col-lg-5"><?php if($u['role']!='pelapor'):?><div class="box"><h6>Perbarui status</h6><form method="post"><select name="status" class="form-select mb-2"><?php foreach(['Baru','Diproses','Selesai'] as $s)echo "<option".($c['status']==$s?' selected':'').">$s</option>";?></select><textarea name="tanggapan" rows="3" maxlength="1000" class="form-control mb-2" placeholder="Tanggapan untuk pelapor"></textarea><button class="btn btn-navy w-100">Simpan</button></form></div><?php endif;?>
<div class="box"><h6>Tanggapan dan riwayat penanganan</h6><?php if(!$resp)echo '<div class="empty">Belum ada tanggapan.</div>';else{echo '<div class="tl">';foreach($resp as $r)echo '<div>'.badge($r['status']).' <small class="text-muted">'.date('d/m/Y H:i',strtotime($r['created_at'])).' &middot; '.e($r['nama']).'</small>'.($r['tanggapan']?'<div>'.nl2br(e($r['tanggapan'])).'</div>':'').'</div>';echo '</div>';}?></div></div></div>
<?php bottom();
