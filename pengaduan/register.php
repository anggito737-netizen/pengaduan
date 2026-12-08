<?php require 'inc/config.php';
$err='';$v=['nama'=>'','username'=>'','jenis'=>'Siswa'];
if($_SERVER['REQUEST_METHOD']=='POST'){
  $v=['nama'=>trim($_POST['nama']??''),'username'=>trim($_POST['username']??''),'jenis'=>$_POST['jenis']??''];$pw=$_POST['password']??'';
  if(strlen($v['nama'])<3||strlen($v['nama'])>100)$err='Nama 3-100 karakter.';
  elseif(!preg_match('/^[a-zA-Z0-9_]{4,30}$/',$v['username']))$err='Username 4-30 karakter (huruf, angka, underscore).';
  elseif(!in_array($v['jenis'],['Siswa','Wali Murid','Guru']))$err='Jenis pelapor tidak valid.';
  elseif(strlen($pw)<6)$err='Password minimal 6 karakter.';
  elseif(one(q("SELECT id FROM users WHERE username=?",'s',$v['username'])))$err='Username sudah dipakai.';
  else{q("INSERT INTO users(nama,username,password,role,jenis_pelapor) VALUES(?,?,?,'pelapor',?)",'ssss',$v['nama'],$v['username'],password_hash($pw,PASSWORD_DEFAULT),$v['jenis']);flash('Registrasi berhasil. Silakan login.');go('login.php');}
}?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registrasi</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body>
<div class="authbox box"><h4 class="page-title">Registrasi Pelapor</h4><?php if($err):?><div class="alert alert-danger"><?=e($err)?></div><?php endif;?>
<form method="post"><div class="mb-3"><label class="form-label">Nama lengkap</label><input name="nama" class="form-control" value="<?=e($v['nama'])?>" required></div>
<div class="mb-3"><label class="form-label">Saya mendaftar sebagai</label><div class="row g-2">
<?php foreach(['Siswa'=>'mortarboard','Wali Murid'=>'people','Guru'=>'person-workspace'] as $j=>$ic):?>
<div class="col-4"><input type="radio" class="btn-check" name="jenis" id="j<?=$ic?>" value="<?=$j?>" <?=$v['jenis']==$j?'checked':''?> required><label class="btn btn-outline-primary w-100 py-3" for="j<?=$ic?>"><i class="bi bi-<?=$ic?> d-block fs-3"></i><small><?=$j?></small></label></div>
<?php endforeach;?></div></div>
<div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" value="<?=e($v['username'])?>" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="6" required></div><button class="btn btn-navy w-100">Daftar</button></form>
<p class="mt-3 mb-0 small text-center">Sudah punya akun? <a href="login.php">Login</a></p></div></body></html>