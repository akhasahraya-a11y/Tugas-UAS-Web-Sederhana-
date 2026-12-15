<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Booking</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Booking</li>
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
            <h3 class="card-title">Data Booking</h3>
          </div>
          <div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-bordered table-hover text-nowrap">
  <tr><th>No</th><th>Nama Pelanggan</th><th>No. HP</th><th>Layanan</th><th>Barber</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr>
<?php

$data=$db->sql("
  SELECT booking.*,users.nama,users.no_hp,layanan.nama_layanan,barber.nama_barber
  FROM booking
  JOIN users ON booking.id_user = users.id_user
  JOIN layanan ON booking.id_layanan = layanan.id_layanan
  JOIN barber ON booking.id_barber = barber.id_barber
  ORDER BY (booking.status_booking='Menunggu Konfirmasi') DESC,booking.tanggal_pemesanan ASC, booking.id_booking ASC
");

$a=0;
foreach ($data as $d) {
  $a++;

  if($d['status_booking']=="Menunggu Konfirmasi"){
    $status="<a href='./?page=status-booking&id=$d[id_booking]&status=Dikonfirmasi' class='btn btn-success btn-sm'>Setujui</a>
    <a href='./?page=status-booking&id=$d[id_booking]&status=Ditolak' class='btn btn-danger btn-sm'>Tolak</a>";
  }else{
    $status=$d['status_booking'];
  }

  echo"<tr><td>$a</td><td>$d[nama]</td><td>$d[no_hp]</td><td>$d[nama_layanan]</td><td>$d[nama_barber]</td><td>$d[tanggal_booking]</td><td>$d[jam_mulai] - $d[jam_selesai]</td><td>$status</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=8 align=center>Tidak ada booking.</td></tr>";
}else{
  echo"<tr><td colspan=8 align=center>
  Ada <font color=green>$a</font> Booking.</td></tr>";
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