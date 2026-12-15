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
            <h3 class="card-title">Riwayat Booking</h3>
            <div class="card-tools">
              <a href="./?page=tambah-booking" class="btn btn-primary btn-sm">Tambah Booking</a>
            </div>
          </div>
          <div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-bordered table-hover text-nowrap">
  <tr><th>No</th><th>Layanan</th><th>Barber</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>No Antrian</th></tr>
<?php
$idu=$_SESSION['id_user'];

$data=$db->sql("
  SELECT booking.*, layanan.nama_layanan, barber.nama_barber, antrean.nomor_antrean
  FROM booking
  JOIN layanan ON booking.id_layanan = layanan.id_layanan
  JOIN barber ON booking.id_barber = barber.id_barber
  LEFT JOIN antrean ON antrean.id_booking = booking.id_booking
  WHERE booking.id_user = '$idu'
  ORDER BY booking.tanggal_booking DESC, booking.jam_mulai DESC
");

$a=0;
foreach ($data as $d) {
  $a++;
  $jam=substr($d['jam_mulai'],0,5)." - ".substr($d['jam_selesai'],0,5);
  $nomor=empty($d['nomor_antrean']) ? "-" : $d['nomor_antrean'];

  echo"<tr><td>$a</td><td>$d[nama_layanan]</td><td>$d[nama_barber]</td><td>$d[tanggal_booking]</td><td>$jam</td><td>$d[status_booking]</td><td>$nomor</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=7 align=center>Kamu belum pernah booking.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>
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