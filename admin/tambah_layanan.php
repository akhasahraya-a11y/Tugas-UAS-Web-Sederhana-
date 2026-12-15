<?php

$id=$_GET['id'];

if(!empty($id)){
  $data=$db->get("layanan",['id_layanan'=>$id]);
}

if($_POST['csimpan']){
  $tnama=$_POST['tnama'];
  $tdeskripsi=$_POST['tdeskripsi'];
  $tharga=$_POST['tharga'];
  $tdurasi=$_POST['tdurasi'];
  $tstatus=$_POST['tstatus'];

  if(empty($id)){
    $db->insert("layanan",[
      'nama_layanan'=>$tnama,
      'deskripsi'=>$tdeskripsi,
      'harga'=>$tharga,
      'durasi'=>$tdurasi,
      'status'=>$tstatus
    ]);
  }else{
    $db->save("layanan",[
      'nama_layanan'=>$tnama,
      'deskripsi'=>$tdeskripsi,
      'harga'=>$tharga,
      'durasi'=>$tdurasi,
      'status'=>$tstatus
    ],['id_layanan'=>$id]);
  }

  echo"<script>window.location.assign('./?page=layanan');</script>";
}

?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Tambah Layanan</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Layanan</li>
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
                <tr><td>Nama Layanan</td><td>
                  <input type="text" name="tnama" class="form-control" value="<?=$data['nama_layanan'];?>">
                </td></tr>
                <tr><td>Deskripsi</td><td>
                  <textarea class="form-control" name="tdeskripsi"><?=$data['deskripsi'];?></textarea>
                </td></tr>
                <tr><td>Harga (Rp)</td><td>
                  <input type="number" name="tharga" class="form-control" value="<?=$data['harga'];?>">
                </td></tr>
                <tr><td>Durasi (menit)</td><td>
                  <input type="number" name="tdurasi" class="form-control" value="<?=$data['durasi'];?>">
                </td></tr>
                <tr><td>Status</td><td>
                  <select name="tstatus" class="form-control">
                    <option value="aktif" <?= $data['status']=='aktif' ? 'selected' : ''; ?>>Aktif</option>
                    <option value="nonaktif" <?= $data['status']=='nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                  </select>
                </td></tr>
                <tr><td></td><td>
                  <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
                </td></tr>
              </table>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>