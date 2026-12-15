<?php
$id=$_GET['id'];
$status=$_GET['status'];

if(!empty($id) && in_array($status,['Dilayani','Selesai','Dibatalkan'])){
  $db->save("antrean",['status_antrean'=>$status],['id_antrean'=>$id]);
  echo "<script>window.location.assign('./?page=antrian');</script>";
}

