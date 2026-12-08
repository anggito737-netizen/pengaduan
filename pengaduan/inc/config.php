<?php
session_start();
define('BASE','/pengaduan');
mysqli_report(MYSQLI_REPORT_OFF);
$db=new mysqli('localhost','root','','pengaduan_sekolah');
if($db->connect_error)die('Database belum di-import. Import database.sql lewat phpMyAdmin.');
$db->set_charset('utf8mb4');
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function q($sql,$t='',...$p){global $db;$s=$db->prepare($sql);if($t)$s->bind_param($t,...$p);$s->execute();return $s;}
function rows($s){return $s->get_result()->fetch_all(MYSQLI_ASSOC);}
function one($s){return $s->get_result()->fetch_assoc();}
function cfg($k){static $c=null;if($c===null)$c=array_column(rows(q("SELECT skey,sval FROM settings")),'sval','skey');return $c[$k]??'';}
function logit($t){q("INSERT INTO activity_logs(user_id,aktivitas) VALUES(?,?)",'is',$_SESSION['u']['id']??null,$t);}
function go($u){header('Location: '.$u);exit;}
function flash($m,$t='success'){$_SESSION['f']=[$m,$t];}
function need(...$roles){
  if(empty($_SESSION['u']))go(BASE.'/login.php');
  if($roles&&!in_array($_SESSION['u']['role'],$roles)){http_response_code(403);exit('<h3 style="font-family:sans-serif;padding:2rem">403 - Anda tidak berhak mengakses halaman ini. <a href="'.BASE.'/">Kembali</a></h3>');}
}
function home(){return BASE.'/'.$_SESSION['u']['role'].'/dashboard.php';}
function badge($s){$c=['Baru'=>'bg-info text-dark','Diproses'=>'bg-warning text-dark','Selesai'=>'bg-success'][$s]??'bg-secondary';return "<span class='badge $c'>".e($s)."</span>";}
function stats($uid=null){
  $w=$uid?'WHERE user_id='.(int)$uid:'';
  $r=array_column(rows(q("SELECT status,COUNT(*) n FROM complaints $w GROUP BY status")),'n','status');
  $r['Baru']=$r['Baru']??0;$r['Diproses']=$r['Diproses']??0;$r['Selesai']=$r['Selesai']??0;$r['Total']=array_sum($r);return $r;
}
function cards($s){
  $d=[['Total','Total Laporan','journal-text','navy'],['Baru','Baru','bell','info'],['Diproses','Diproses','hourglass-split','warn'],['Selesai','Selesai','check-circle','ok']];
  echo '<div class="row g-3 mb-4">';
  foreach($d as $x)echo "<div class='col-6 col-lg-3'><div class='stat {$x[3]}'><i class='bi bi-{$x[2]}'></i><div><div class='n'>{$s[$x[0]]}</div><div class='l'>{$x[1]}</div></div></div></div>";
  echo '</div>';
}
function table($rs,$role){
  if(!$rs){echo '<div class="empty">Belum ada laporan.</div>';return;}
  echo '<div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Nomor</th><th>Judul</th><th>Kategori</th>'.($role!='pelapor'?'<th>Pelapor</th>':'').'<th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody>';
  foreach($rs as $r)echo '<tr><td class="text-nowrap">'.e($r['nomor_pengaduan']).'</td><td>'.e($r['judul']).'</td><td>'.e($r['nama_kategori']).'</td>'.($role!='pelapor'?'<td>'.e($r['nama']).'</td>':'').'<td class="text-nowrap">'.date('d/m/Y H:i',strtotime($r['tanggal'])).'</td><td>'.badge($r['status']).'</td><td><a class="btn btn-sm btn-outline-primary" href="'.BASE.'/detail.php?id='.$r['id'].'">Detail</a></td></tr>';
  echo '</tbody></table></div>';
}
const SELECT_C="SELECT c.*,k.nama_kategori,u.nama,u.jenis_pelapor FROM complaints c JOIN categories k ON k.id=c.category_id JOIN users u ON u.id=c.user_id";
function top($t){
  $u=$_SESSION['u'];$r=$u['role'];
  $m=['pelapor'=>[['dashboard.php','house','Dashboard'],['buat.php','plus-circle','Buat Laporan'],['riwayat.php','clock-history','Riwayat Pengaduan']],
  'petugas'=>[['dashboard.php','house','Dashboard'],['laporan.php','inbox','Manajemen Pengaduan']],
  'admin'=>[['dashboard.php','speedometer2','Dashboard'],['../petugas/laporan.php','inbox','Semua Laporan'],['users.php','people','Pengguna'],['kategori.php','tags','Kategori'],['aktivitas.php','activity','Aktivitas'],['pengaturan.php','gear','Pengaturan']]][$r];
  $cur=basename($_SERVER['SCRIPT_NAME']);
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' - Pengaduan Sekolah</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="'.BASE.'/assets/style.css" rel="stylesheet"></head><body>';
  echo '<nav class="topbar"><button class="btn btn-sm text-white d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sb"><i class="bi bi-list fs-4"></i></button><a class="brand" href="'.BASE.'/"><i class="bi bi-megaphone-fill"></i> '.e(cfg('nama_sekolah')).'</a><span class="ms-auto text-white small d-none d-sm-block">'.e($u['nama']).' ('.ucfirst($r).')</span><a href="'.BASE.'/logout.php" class="btn btn-sm btn-light ms-3"><i class="bi bi-box-arrow-right"></i> Logout</a></nav>';
  echo '<div class="offcanvas-lg offcanvas-start sidebar" id="sb"><div class="p-3 d-lg-none text-end"><button class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sb"></button></div><ul class="nav flex-column">';
  foreach($m as $i)echo '<li><a class="nav-link'.(basename($i[0])==$cur?' active':'').'" href="'.BASE.'/'.$r.'/'.$i[0].'"><i class="bi bi-'.$i[1].'"></i> '.$i[2].'</a></li>';
  echo '</ul></div><main class="content"><h4 class="page-title">'.e($t).'</h4>';
  if(!empty($_SESSION['f'])){echo '<div class="alert alert-'.$_SESSION['f'][1].' alert-dismissible fade show">'.e($_SESSION['f'][0]).'<button class="btn-close" data-bs-dismiss="alert"></button></div>';unset($_SESSION['f']);}
}
function bottom(){echo '</main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';}
