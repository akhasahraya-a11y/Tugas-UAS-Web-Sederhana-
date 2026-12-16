<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Antrian Hari Ini</h1>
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
            <h3 class="card-title">Antrian Hari Ini</h3>
          </div>
          <div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-bordered table-hover text-nowrapp">
  <tr><th>No Antrian</th><th>Tanggal Antrian</th><th>Jam</th><th>Layanan</th><th>Barber</th><th>Status</th></tr>
<?php

$data=$db->sql("
  SELECT antrean.*, layanan.nama_layanan, barber.nama_barber, booking.jam_mulai, booking.jam_selesai
  FROM antrean
  JOIN layanan ON antrean.id_layanan = layanan.id_layanan
  JOIN barber ON antrean.id_barber = barber.id_barber
  JOIN booking ON antrean.id_booking = booking.id_booking
  WHERE antrean.tanggal_antrean = CURDATE()
  ORDER BY FIELD(antrean.status_antrean,'Dilayani','Menunggu','Selesai','Dibatalkan'), antrean.nomor_antrean ASC
");

$a=0;
foreach ($data as $d) {
  $a++;
  $jam=substr($d['jam_mulai'],0,5)." - ".substr($d['jam_selesai'],0,5);
  echo"<tr><td>$d[nomor_antrean]</td><td>$d[tanggal_antrean]</td><td>$jam</td><td>$d[nama_layanan]</td><td>$d[nama_barber]</td><td>$d[status_antrean]</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=6 align=center>Tidak ada antrian hari ini.</td></tr>";
}else{
  echo"<tr><td colspan=6 align=center>
  Total <font color=green>$a</font> Antrian.</td></tr>";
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