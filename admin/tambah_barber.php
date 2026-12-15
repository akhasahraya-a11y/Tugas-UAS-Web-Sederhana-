<?php

$id=$_GET['id'];
$hari=['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];

$data=[];
$jadwal=[];

if(!empty($id)){
  $data=$db->get("barber",['id_barber'=>$id]);
  foreach ($db->getWhere("jadwal",['id_barber'=>$id]) as $j) {
    $jadwal[$j['hari']]=$j;
  }
}

if($_POST['csimpan']){
  $tnama=$_POST['tnama'];
  $thp=$_POST['thp'];
  $tstatus=$_POST['tstatus'];

  if(empty($id)){
    $simpan=$db->insert("barber",[
      'nama_barber'=>$tnama,
      'no_hp'=>$thp,
      'status'=>$tstatus
    ]);

    if($simpan==1){
      $m=$db->sql("select max(id_barber) as id from barber");
      $id=$m[0]['id'];
    }
  }else{
    $db->save("barber",[
      'nama_barber'=>$tnama,
      'no_hp'=>$thp,
      'status'=>$tstatus
    ],['id_barber'=>$id]);
  }

  if(!empty($id)){
    foreach ($hari as $h) {
      $statusj = ($_POST['tstatusj'][$h]=='aktif') ? 'aktif' : 'libur';
      $buka  = !empty($_POST['tbuka'][$h])  ? date('H:i:s',strtotime($_POST['tbuka'][$h]))  : '09:00:00';
      $tutup = !empty($_POST['ttutup'][$h]) ? date('H:i:s',strtotime($_POST['ttutup'][$h])) : '20:00:00';

      $isi=['jam_buka'=>$buka,'jam_tutup'=>$tutup,'status_jadwal'=>$statusj];

      if($db->countWhere("jadwal",['id_barber'=>$id,'hari'=>$h])==0){
        $db->insert("jadwal",array_merge(['id_barber'=>$id,'hari'=>$h],$isi));
      }else{
        $db->save("jadwal",$isi,['id_barber'=>$id,'hari'=>$h]);
      }
    }
  }

  echo"<script>window.location.assign('./?page=barber');</script>";
}

?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Tambah Barber</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Barber</li>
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
            <h3 class="card-title">Masukkan data dengan benar</h3>
          </div>
          <div class="card-body">
            <form method="post" action="#">
              <table>
                <tr><td>Nama Barber</td><td>
                  <input type="text" name="tnama" class="form-control" value="<?=$data['nama_barber'] ?? '';?>">
                </td></tr>
                <tr><td>No. HP</td><td>
                  <input type="text" name="thp" class="form-control" value="<?=$data['no_hp'] ?? '';?>">
                </td></tr>
                <tr><td>Status</td><td>
                  <select name="tstatus" class="form-control">
                    <option value="aktif" <?= ($data['status'] ?? '')=='aktif' ? 'selected' : ''; ?>>Aktif</option>
                    <option value="nonaktif" <?= ($data['status'] ?? '')=='nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                  </select>
                </td></tr>
              </table>

              <h5 class="mt-4">Jadwal Kerja</h5>
              <table class="table table-bordered">
                <tr><th>Hari</th><th>Status</th><th>Jam Buka</th><th>Jam Tutup</th></tr>
<?php
foreach ($hari as $h) {
  $st = $jadwal[$h]['status_jadwal'] ?? ($h=='Minggu' ? 'libur' : 'aktif');
  $bk = substr($jadwal[$h]['jam_buka'] ?? '09:00:00',0,5);
  $tt = substr($jadwal[$h]['jam_tutup'] ?? '20:00:00',0,5);
  $pa = ($st=='aktif') ? "selected" : "";
  $pl = ($st=='libur') ? "selected" : "";

  echo"<tr><td>$h</td>
  <td><select name='tstatusj[$h]' class='form-control'>
    <option value='aktif' $pa>Aktif</option>
    <option value='libur' $pl>Libur</option>
  </select></td>
  <td><input type='time' name='tbuka[$h]' class='form-control' value='$bk'></td>
  <td><input type='time' name='ttutup[$h]' class='form-control' value='$tt'></td></tr>";
}
?>
              </table>

              <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
              <a href="./?page=barber" class="btn btn-secondary">Kembali</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>