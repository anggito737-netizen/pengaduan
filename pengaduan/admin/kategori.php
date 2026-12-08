<?php require '../inc/config.php';need('admin');
if($_SERVER['REQUEST_METHOD']=='POST'){
  $a=$_POST['aksi']??'';$id=(int)($_POST['id']??0);$n=trim($_POST['nama']??'');
  if($a=='hapus'){if(one(q("SELECT COUNT(*) n FROM complaints WHERE category_id=?",'i',$id))['n']>0)flash('Kategori masih dipakai laporan, tidak dapat dihapus.','danger');else{q("DELETE FROM categories WHERE id=?",'i',$id);logit("Menghapus kategori #$id");flash('Kategori dihapus.');}}
  elseif($n===''||strlen($n)>100)flash('Nama kategori wajib (maks 100 karakter).','danger');
  elseif($id){q("UPDATE categories SET nama_kategori=? WHERE id=?",'si',$n,$id);logit("Mengubah kategori $n");flash('Kategori diperbarui.');}
  else{q("INSERT INTO categories(nama_kategori) VALUES(?)",'s',$n);logit("Menambah kategori $n");flash('Kategori ditambahkan.');}
  go('kategori.php');
}
$list=rows(q("SELECT * FROM categories ORDER BY id"));top('Manajemen Kategori');?>
<div class="box"><form method="post" class="row g-2"><div class="col-md-8"><input name="nama" class="form-control" placeholder="Nama kategori baru" required></div><div class="col-md-4"><button class="btn btn-navy">Tambah kategori</button></div></form></div>
<div class="box"><?php foreach($list as $x):?><form method="post" class="row g-2 mb-2"><input type="hidden" name="id" value="<?=$x['id']?>"><div class="col-md-7"><input name="nama" class="form-control" value="<?=e($x['nama_kategori'])?>"></div>
<div class="col-md-5"><button class="btn btn-outline-primary">Simpan</button> <button name="aksi" value="hapus" class="btn btn-outline-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</button></div></form><?php endforeach;?></div><?php bottom();
