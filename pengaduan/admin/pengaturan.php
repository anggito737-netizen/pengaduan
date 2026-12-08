<?php require '../inc/config.php';need('admin');
$K=['nama_sekolah'=>'Nama sekolah','tagline'=>'Tagline landing page','kontak'=>'Kontak'];
if($_SERVER['REQUEST_METHOD']=='POST'){
  foreach($K as $k=>$_){$v=trim($_POST[$k]??'');if($v===''||strlen($v)>200){flash('Semua isian wajib (maks 200 karakter).','danger');go('pengaturan.php');}}
  foreach($K as $k=>$_)q("REPLACE INTO settings(skey,sval) VALUES(?,?)",'ss',$k,trim($_POST[$k]));
  logit('Mengubah pengaturan website');flash('Pengaturan disimpan.');go('pengaturan.php');
}
top('Pengaturan Website');?>
<div class="box"><form method="post"><?php foreach($K as $k=>$l)echo '<div class="mb-3"><label class="form-label">'.$l.'</label><input name="'.$k.'" class="form-control" value="'.e(cfg($k)).'" required></div>';?><button class="btn btn-navy">Simpan pengaturan</button></form></div><?php bottom();
