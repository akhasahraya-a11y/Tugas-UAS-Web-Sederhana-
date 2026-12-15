<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Jadwal Barber</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Jadwal Barber</li>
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
            <h3 class="card-title">Jam Kerja Barber</h3>
            <div class="card-tools">
              <a href="./?page=tambah-booking" class="btn btn-primary btn-sm">Booking Sekarang</a>
            </div>
          </div>
          <div class="card-body">

<div class="table-responsive">
<table class="table table-striped table-bordered table-hover text-nowrap">
<?php

$hari=['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
$hariIni=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][date('w')];

echo "<tr><th>Barber</th>";
foreach ($hari as $h) {
  $tanda = ($h==$hariIni) ? " <span class='badge text-bg-primary'>Hari ini</span>" : "";
  echo "<th>$h$tanda</th>";
}
echo "</tr>";

$barber=$db->getWhere("barber",['status'=>'aktif']);

$a=0;
foreach ($barber as $b) {
  $a++;

  $jadwal=[];
  foreach ($db->getWhere("jadwal",['id_barber'=>$b['id_barber']]) as $j) {
    $jadwal[$j['hari']]=$j;
  }

  echo "<tr><td>$b[nama_barber]</td>";
  foreach ($hari as $h) {
    if(empty($jadwal[$h])){
      $isi="-";
    }elseif($jadwal[$h]['status_jadwal']=="aktif"){
      $isi=substr($jadwal[$h]['jam_buka'],0,5)." - ".substr($jadwal[$h]['jam_tutup'],0,5);
    }else{
      $isi="<span class='badge text-bg-secondary'>Libur</span>";
    }
    echo "<td>$isi</td>";
  }
  echo "</tr>";
}

if($a==0){
  echo "<tr><td colspan=8 align=center>Belum ada barber aktif.</td></tr>";
}else{
  echo "<tr><td colspan=8 align=center>
  Ada <font color=green>$a</font> barber aktif.</td></tr>";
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