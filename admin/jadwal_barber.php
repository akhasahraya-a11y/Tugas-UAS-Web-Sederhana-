<?php
$id=$_GET['id'];
$d=$db->get("barber",['id_barber'=>$id]);

$jadwal=[];
foreach ($db->getWhere("jadwal",['id_barber'=>$id]) as $j) {
  $jadwal[$j['hari']]=$j;
}

$hari=['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
$hariIni=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][date('w')];
?>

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
            <li class="breadcrumb-item"><a href="./?page=barber">Barber</a></li>
            <li class="breadcrumb-item active" aria-current="page">Jadwal</li>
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
            <h3 class="card-title">Jam Kerja <?= $d['nama_barber']; ?></h3>
            <div class="card-tools">
              <a href="./?page=tambah-barber&id=<?= $d['id_barber']; ?>" class="btn btn-warning btn-sm">Ubah Jadwal</a>
              <a href="./?page=barber" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
          </div>
          <div class="card-body">

<div class="table-responsive">
<table class="table table-striped table-bordered table-hover text-nowrap">
<?php

if(empty($d)){
  echo "<tr><td align=center>Barber tidak ditemukan.</td></tr>";
}else{

  echo "<tr>";
  foreach ($hari as $h) {
    $tanda = ($h==$hariIni) ? " <span class='badge text-bg-primary'>Hari ini</span>" : "";
    echo "<th>$h$tanda</th>";
  }
  echo "</tr>";

  echo "<tr>";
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

?>
</table>
</div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>