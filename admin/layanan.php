<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Layanan</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Layanan</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Data Layanan</h3>
            <div class="card-tools">
              <a href="./?page=tambah-layanan" class="btn btn-primary btn-sm">Tambah</a>
            </div>
          </div>
          <div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Nama Layanan</th><th>Deskripsi</th><th>Harga</th><th>Durasi</th><th>Status</th><th>Opsi</th></tr>
<?php

$data=$db->show("layanan");

$a=0;
foreach ($data as $d) {
  $a++;
  $harga=number_format($d['harga'], 0, ',', '.');

  echo"<tr><td>$a</td><td>$d[nama_layanan]</td><td>$d[deskripsi]</td><td>Rp $harga</td><td>$d[durasi] menit</td><td>$d[status]</td><td>
  <a href='./?page=tambah-layanan&id=$d[id_layanan]' class='btn btn-warning btn-sm'>Edit</a>";
}

if($a==0){
  echo"<tr><td colspan=7 align=center>Belum ada data layanan.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>
  Ditemukan <font color=green>$a</font> layanan.</td></tr>";
}

?>

</table>
</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>