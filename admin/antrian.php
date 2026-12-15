<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Antrian</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Antrian</li>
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
            <h3 class="card-title">Data Antrian</h3>
          </div>
          <div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-bordered table-hover text-nowrap">
  <tr><th>No Antrian</th><th>Jam</th><th>Nama Pelanggan</th><th>No. HP</th><th>Layanan</th><th>Barber</th><th>Status</th></tr>
<?php

$data=$db->sql("
  SELECT antrean.*, layanan.nama_layanan, barber.nama_barber, booking.jam_mulai
  FROM antrean
  JOIN layanan ON antrean.id_layanan = layanan.id_layanan
  JOIN barber ON antrean.id_barber = barber.id_barber
  LEFT JOIN booking ON antrean.id_booking = booking.id_booking
  WHERE antrean.tanggal_antrean = CURDATE()
  ORDER BY FIELD(antrean.status_antrean,'Dilayani','Menunggu','Selesai','Dibatalkan'),
  antrean.nomor_antrean ASC
");

$a=0;
foreach ($data as $d) {
  $a++;

  $jam = empty($d['jam_mulai']) ? "-" : substr($d['jam_mulai'],0,5);

  if($d['status_antrean']=="Menunggu"){
    $status="<a href='./?page=status-antrian&id=$d[id_antrean]&status=Dilayani' class='btn btn-success btn-sm'>Panggil</a>
    <a href='./?page=status-antrian&id=$d[id_antrean]&status=Dibatalkan' class='btn btn-danger btn-sm'>Batal</a>";
  }elseif($d['status_antrean']=="Dilayani"){
    $status="<a href='./?page=status-antrian&id=$d[id_antrean]&status=Selesai' class='btn btn-primary btn-sm'>Selesai</a>";
  }else{
    $status=$d['status_antrean'];
  }

  echo"<tr><td>$d[nomor_antrean]</td><td>$jam</td><td>$d[nama_pelanggan]</td><td>$d[no_hp]</td><td>$d[nama_layanan]</td><td>$d[nama_barber]</td><td>$status</td></tr>";
}
if($a==0){
  echo"<tr><td colspan=7 align=center>Tidak ada antrian.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>
  Ada <font color=green>$a</font> Antrian.</td></tr>";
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