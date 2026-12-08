<?php require '../inc/config.php';need('admin');
$me=$_SESSION['u']['id'];
if($_SERVER['REQUEST_METHOD']=='POST'){
  $a=$_POST['aksi']??'';
  if($a=='hapus'){$id=(int)$_POST['id'];if($id==$me)flash('Tidak dapat menghapus akun sendiri.','danger');else{q("DELETE FROM users WHERE id=?",'i',$id);logit("Menghapus user #$id");flash('Akun dihapus (beserta laporannya).');}go('users.php');}
  $id=(int)($_POST['id']??0);$n=trim($_POST['nama']);$un=trim($_POST['username']);$ro=$_POST['role'];$pw=$_POST['password'];$j=$_POST['jenis']?:null;
  if($ro!='pelapor')$j=null;
  $err=null;
  if(strlen($n)<3||!preg_match('/^[a-zA-Z0-9_]{4,30}$/',$un)||!in_array($ro,['admin','petugas','pelapor'])||($ro=='pelapor'&&!in_array($j,['Siswa','Wali Murid','Guru'])))$err='Data tidak valid (pelapor wajib memilih jenis).';
  elseif(($x=one(q("SELECT id FROM users WHERE username=?",'s',$un)))&&$x['id']!=$id)$err='Username sudah dipakai.';
  elseif((!$id||$pw!=='')&&strlen($pw)<6)$err='Password minimal 6 karakter.';
  if($err){flash($err,'danger');go('users.php'.($id?"?edit=$id":''));}
  if($id){q("UPDATE users SET nama=?,username=?,role=?,jenis_pelapor=? WHERE id=?",'ssssi',$n,$un,$ro,$j,$id);if($pw!=='')q("UPDATE users SET password=? WHERE id=?",'si',password_hash($pw,PASSWORD_DEFAULT),$id);logit("Mengubah user $un");}
  else{q("INSERT INTO users(nama,username,password,role,jenis_pelapor) VALUES(?,?,?,?,?)",'sssss',$n,$un,password_hash($pw,PASSWORD_DEFAULT),$ro,$j);logit("Menambah user $un");}
  flash('Data akun disimpan.');go('users.php');
}
$ed=isset($_GET['edit'])?one(q("SELECT * FROM users WHERE id=?",'i',(int)$_GET['edit'])):null;
$list=rows(q("SELECT * FROM users ORDER BY role,nama"));top('Manajemen Pengguna');?>
<div class="box"><h6><?=$ed?'Edit akun':'Tambah akun'?></h6><form method="post" class="row g-2"><input type="hidden" name="id" value="<?=$ed['id']??0?>">
<div class="col-md-3"><input name="nama" class="form-control" placeholder="Nama" value="<?=e($ed['nama']??'')?>" required></div>
<div class="col-md-2"><input name="username" class="form-control" placeholder="Username" value="<?=e($ed['username']??'')?>" required></div>
<div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="<?=$ed?'Kosongkan jika tetap':'Password'?>" <?=$ed?'':'required'?>></div>
<div class="col-md-2"><select name="role" class="form-select"><?php foreach(['pelapor','petugas','admin'] as $r)echo "<option".(($ed['role']??'pelapor')==$r?' selected':'').">$r</option>";?></select></div>
<div class="col-md-2"><select name="jenis" class="form-select"><option value="">- Jenis -</option><?php foreach(['Siswa','Wali Murid','Guru'] as $j)echo "<option".(($ed['jenis_pelapor']??'')==$j?' selected':'').">$j</option>";?></select></div>
<div class="col-md-1"><button class="btn btn-navy w-100">Simpan</button></div></form><?php if($ed)echo '<a href="users.php" class="small">Batal edit</a>';?></div>
<div class="box"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Jenis</th><th></th></tr></thead><tbody>
<?php foreach($list as $x):?><tr><td><?=e($x['nama'])?></td><td><?=e($x['username'])?></td><td><?=e($x['role'])?></td><td><?=e($x['jenis_pelapor'])?></td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?=$x['id']?>">Edit</a>
<?php if($x['id']!=$me):?><form method="post" class="d-inline" onsubmit="return confirm('Hapus akun ini beserta laporannya?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form><?php endif;?></td></tr><?php endforeach;?></tbody></table></div></div><?php bottom();
