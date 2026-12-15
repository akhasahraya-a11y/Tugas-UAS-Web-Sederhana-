<?php
$pesan="";

if($_POST['csimpan']){
  $idu=$_SESSION['id_user'];
  $tlayanan=$_POST['tlayanan'];
  $tbarber=$_POST['tbarber'];
  $ttgl=$_POST['ttgl'];
  $tjam=$_POST['tjam'];

  $l=$db->get("layanan",['id_layanan'=>$tlayanan]);

    if(empty($l) || empty($tbarber) || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$ttgl) || !strtotime($ttgl) || !preg_match('/^\d{2}:\d{2}/',$tjam) || !strtotime($tjam)){
    $pesan="Data belum lengkap, silakan isi semua kolom.";
  }else{
    $mulai=date('H:i:s',strtotime($tjam));
    $selesai=date('H:i:s',strtotime("$tjam +$l[durasi] minutes"));
    $hari=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][date('w',strtotime($ttgl))];

    $j=$db->sql("select * from jadwal where id_barber='$tbarber' and hari='$hari' and status_jadwal='aktif'");

    $b=$db->sql("select id_booking from booking
      where id_barber='$tbarber' and tanggal_booking='$ttgl'
      and status_booking in ('Menunggu Konfirmasi','Dikonfirmasi')
      and jam_mulai<'$selesai' and jam_selesai>'$mulai'");

    if($ttgl<date('Y-m-d')){
      $pesan="Tanggal booking sudah lewat.";
    }elseif($ttgl==date('Y-m-d') && $mulai<=date('H:i:s')){
      $pesan="Jam booking sudah lewat.";
    }elseif(empty($j)){
      $pesan="Barber libur pada hari $hari.";
    }elseif($mulai<$j[0]['jam_buka'] || $selesai>$j[0]['jam_tutup'] || $selesai<=$mulai){
      $buka=substr($j[0]['jam_buka'],0,5);
      $tutup=substr($j[0]['jam_tutup'],0,5);
      $pesan="Di luar jam kerja barber ($buka - $tutup), layanan ini selesai pukul ".substr($selesai,0,5).".";
    }elseif(!empty($b)){
      $pesan="Jam tersebut sudah dipesan, silakan pilih jam atau barber lain (Pilih Menit 00/15/30/45).";
    }else{
      $db->insert("booking",[
        'id_user'=>$idu,
        'id_layanan'=>$tlayanan,
        'id_barber'=>$tbarber,
        'tanggal_booking'=>$ttgl,
        'jam_mulai'=>$mulai,
        'jam_selesai'=>$selesai,
        'status_booking'=>'Menunggu Konfirmasi',
        'tanggal_pemesanan'=>date('Y-m-d H:i:s')
      ]);

      echo"<script>window.location.assign('./?page=booking');</script>";
    }
  }
}

?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Tambah Booking</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Booking</li>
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
            <h3 class="card-title">Pilih layanan, barber, dan waktu kunjungan (Pilih Menit 00/15/30/45)</h3>
          </div>
          <div class="card-body">

<?php
if($pesan!=""){
  echo"<div class='alert alert-danger'>$pesan</div>";
}
?>

            <form method="post" action="#">
              <table>
                <tr><td>Layanan</td><td>
                  <select name="tlayanan" class="form-control">
                  <?php
                  foreach ($db->getWhere("layanan",['status'=>'aktif']) as $x) {
                    $pilih = ($_POST['tlayanan']==$x['id_layanan']) ? "selected" : "";
                    $harga = number_format($x['harga'],0,',','.');
                    echo "<option value='$x[id_layanan]' $pilih>$x[nama_layanan] - Rp $harga ($x[durasi] menit)</option>";
                  }
                  ?>
                  </select>
                </td></tr>
                <tr><td>Barber</td><td>
                  <select name="tbarber" class="form-control">
                  <?php
                  foreach ($db->getWhere("barber",['status'=>'aktif']) as $x) {
                    $pilih = ($_POST['tbarber']==$x['id_barber']) ? "selected" : "";
                    echo "<option value='$x[id_barber]' $pilih>$x[nama_barber]</option>";
                  }
                  ?>
                  </select>
                </td></tr>
                <tr><td>Tanggal</td><td>
                  <input type="date" name="ttgl" class="form-control" min="<?=date('Y-m-d');?>" value="<?=htmlspecialchars($_POST['ttgl']);?>">
                </td></tr>
                <tr><td>Jam Mulai</td><td>
                  <input type="time" name="tjam" class="form-control" value="<?=htmlspecialchars($_POST['tjam']);?>">
                </td></tr>
                <tr><td></td><td>
                  <input type="submit" name="csimpan" value="Booking" class="btn btn-primary">
                  <a href="./?page=booking" class="btn btn-secondary">Kembali</a>
                </td></tr>
              </table>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>