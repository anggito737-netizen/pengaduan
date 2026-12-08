<?php require 'inc/config.php';
if(!empty($_SESSION['u']))go(home());
$err='';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $un=trim($_POST['username']??'');$pw=$_POST['password']??'';
  $u=one(q("SELECT * FROM users WHERE username=?",'s',$un));
  if($u&&password_verify($pw,$u['password'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'nama'=>$u['nama'],'role'=>$u['role']];logit('Login');go(home());}
  $err='Username atau password salah.';
}?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body>
<div class="authbox box"><h4 class="page-title">Login</h4><?php if(!empty($_SESSION['f'])){echo '<div class="alert alert-success">'.e($_SESSION['f'][0]).'</div>';unset($_SESSION['f']);}?><?php if($err):?><div class="alert alert-danger"><?=e($err)?></div><?php endif;?>
<form method="post"><div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required autofocus></div><div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div><button class="btn btn-navy w-100">Masuk</button></form>
<p class="mt-3 mb-0 small text-center">Belum punya akun? <a href="register.php">Daftar</a> &middot; <a href="index.php">Beranda</a></p></div></body></html>
