<?php require '../inc/config.php';need('petugas','admin');
$cat=(int)($_GET['kategori']??0);$st=$_GET['status']??'';$s=trim($_GET['q']??'');
$w=[];$t='';$p=[];
if($cat){$w[]='c.category_id=?';$t.='i';$p[]=$cat;}
if(in_array($st,['Baru','Diproses','Selesai'])){$w[]='c.status=?';$t.='s';$p[]=$st;}
if($s!==''){$w[]='(c.judul LIKE ? OR c.nomor_pengaduan LIKE ?)';$t.='ss';$p[]="%$s%";$p[]="%$s%";}
$r=rows(q(SELECT_C.($w?' WHERE '.implode(' AND ',$w):'').' ORDER BY c.id DESC',$t,...$p));
$cats=rows(q("SELECT * FROM categories ORDER BY id"));
top('Manajemen Pengaduan');?>
<div class="box"><form class="row g-2 mb-3"><div class="col-md-4"><input name="q" class="form-control" placeholder="Cari judul / nomor" value="<?=e($s)?>"></div>
<div class="col-md-3"><select name="kategori" class="form-select"><option value="0">Semua kategori</option><?php foreach($cats as $c)echo '<option value="'.$c['id'].'"'.($cat==$c['id']?' selected':'').'>'.e($c['nama_kategori']).'</option>';?></select></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option><?php foreach(['Baru','Diproses','Selesai'] as $x)echo "<option".($st==$x?' selected':'').">$x</option>";?></select></div>
<div class="col-md-2"><button class="btn btn-navy w-100"><i class="bi bi-funnel"></i> Filter</button></div></form><?php table($r,'petugas');?></div><?php bottom();
