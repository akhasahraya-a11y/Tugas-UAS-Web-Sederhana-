<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Barber</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Barber</li>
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
            <h3 class="card-title">Data Barber</h3>
            <div class="card-tools">
              <a href="./?page=tambah-barber" class="btn btn-primary btn-sm">Tambah</a>
            </div>
          </div>
          <div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Nama Barber</th><th>No. HP</th><th>Status</th><th>Opsi</th></tr>
<?php

$data=$db->show("barber");

$a=0;
foreach ($data as $d) {
  $a++;
    echo"<tr><td>$a</td><td>$d[nama_barber]</td><td>$d[no_hp]</td><td>$d[status]</td><td>
  <a href='./?page=jadwal-barber&id=$d[id_barber]' class='btn btn-info btn-sm'>Jadwal</a>
  <a href='./?page=tambah-barber&id=$d[id_barber]' class='btn btn-warning btn-sm'>Edit</a></td></tr>";
}
if($a==0){
  echo"<tr><td colspan=5 align=center>Belum ada data barber.</td></tr>";
}else{
  echo"<tr><td colspan=5 align=center>
  Ditemukan <font color=green>$a</font> barber.</td></tr>";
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