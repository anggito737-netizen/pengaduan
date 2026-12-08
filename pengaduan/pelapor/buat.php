<?php require '../inc/config.php';need('pelapor');
$uid=$_SESSION['u']['id'];$me=one(q("SELECT nama,jenis_pelapor FROM users WHERE id=?",'i',$uid));
$cats=rows(q("SELECT * FROM categories ORDER BY id"));$err='';$v=['category_id'=>'','judul'=>'','isi'=>'','lokasi'=>''];
if($_SERVER['REQUEST_METHOD']=='POST'){
  foreach($v as $k=>$_)$v[$k]=trim($_POST[$k]??'');
  $foto=null;
  if(!one(q("SELECT id FROM categories WHERE id=?",'i',(int)$v['category_id'])))$err='Pilih kategori yang valid.';
  elseif(strlen($v['judul'])<5||strlen($v['judul'])>150)$err='Judul 5-150 karakter.';
  elseif(strlen($v['isi'])<10)$err='Deskripsi minimal 10 karakter.';
  elseif($v['lokasi']===''||strlen($v['lokasi'])>150)$err='Lokasi wajib diisi (maks 150 karakter).';
  elseif(!empty($_FILES['foto']['name'])){
    $f=$_FILES['foto'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
    $mime=$f['error']===0?mime_content_type($f['tmp_name']):'';
    if($f['error']!==0)$err='Upload foto gagal.';
    elseif($f['size']>2*1024*1024)$err='Ukuran foto maksimal 2 MB.';
    elseif(!in_array($ext,['jpg','jpeg','png','webp'])||!in_array($mime,['image/jpeg','image/png','image/webp']))$err='Format foto harus JPG, PNG, atau WEBP.';
    else{$foto=bin2hex(random_bytes(8)).'.'.$ext;move_uploaded_file($f['tmp_name'],'../uploads/'.$foto);}
  }
  if(!$err){
    q("INSERT INTO complaints(nomor_pengaduan,user_id,category_id,judul,isi,lokasi,foto) VALUES(?,?,?,?,?,?,?)",'siissss',uniqid('T'),$uid,$v['category_id'],$v['judul'],$v['isi'],$v['lokasi'],$foto);
    $id=$db->insert_id;$no='ADU-'.date('Ymd').'-'.str_pad($id,4,'0',STR_PAD_LEFT);
    q("UPDATE complaints SET nomor_pengaduan=? WHERE id=?",'si',$no,$id);logit("Membuat laporan $no");
    flash("Laporan terkirim dengan nomor $no.");go('riwayat.php');
  }
}
top('Formulir Pengaduan');if($err)echo '<div class="alert alert-danger">'.e($err).'</div>';?>
<div class="box"><form method="post" enctype="multipart/form-data"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Nama pelapor</label><input class="form-control" value="<?=e($me['nama'])?>" disabled></div>
<div class="col-md-6"><label class="form-label">Jenis pelapor</label><input class="form-control" value="<?=e($me['jenis_pelapor'])?>" disabled></div>
<div class="col-md-6"><label class="form-label">Kategori</label><select name="category_id" class="form-select" required><option value="">- Pilih -</option><?php foreach($cats as $c)echo '<option value="'.$c['id'].'"'.($v['category_id']==$c['id']?' selected':'').'>'.e($c['nama_kategori']).'</option>';?></select></div>
<div class="col-md-6"><label class="form-label">Lokasi kejadian</label><input name="lokasi" class="form-control" value="<?=e($v['lokasi'])?>" required></div>
<div class="col-12"><label class="form-label">Judul laporan</label><input name="judul" class="form-control" value="<?=e($v['judul'])?>" required></div>
<div class="col-12"><label class="form-label">Deskripsi</label><textarea name="isi" rows="5" class="form-control" required><?=e($v['isi'])?></textarea></div>
<div class="col-12"><label class="form-label">Foto bukti (opsional, JPG/PNG/WEBP, maks 2 MB)</label><input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="form-control"></div>
<div class="col-12 text-muted small">Nomor laporan dan tanggal dibuat otomatis saat dikirim.</div>
<div class="col-12"><button class="btn btn-navy"><i class="bi bi-send"></i> Kirim laporan</button></div></div></form></div><?php bottom();