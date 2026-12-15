<?php
$id=$_GET['id'];
$status=$_GET['status'];

if(!empty($id) && in_array($status,['Dikonfirmasi','Ditolak'])){
  $db->save("booking",['status_booking'=>$status],['id_booking'=>$id]);

  if($status=="Dikonfirmasi"){
    $b=$db->get("booking",['id_booking'=>$id]);
    $u=$db->get("users",['id_user'=>$b['id_user']]);

    if($db->countWhere("antrean",['id_booking'=>$id])==0){

      $m=$db->sql("select max(nomor_antrean) as nomor from antrean where tanggal_antrean='$b[tanggal_booking]'");
      $nomor=$m[0]['nomor']+1;

      $db->insert("antrean",[
        'id_booking'=>$id,
        'nama_pelanggan'=>$u['nama'],
        'no_hp'=>(string)$u['no_hp'],
        'id_layanan'=>$b['id_layanan'],
        'id_barber'=>$b['id_barber'],
        'nomor_antrean'=>$nomor,
        'tanggal_antrean'=>$b['tanggal_booking'],
        'status_antrean'=>'Menunggu'
      ]);

      $urut=$db->sql("select antrean.id_antrean from antrean
        join booking on antrean.id_booking=booking.id_booking
        where antrean.tanggal_antrean='$b[tanggal_booking]'
        order by booking.jam_mulai asc, booking.id_booking asc");

      $n=0;
      foreach($urut as $x){
        $n++;
        $db->save("antrean",['nomor_antrean'=>$n+1000],['id_antrean'=>$x['id_antrean']]);
      }

      $n=0;
      foreach($urut as $x){
        $n++;
        $db->save("antrean",['nomor_antrean'=>$n],['id_antrean'=>$x['id_antrean']]);
      }
    }
  }
}

echo "<script>window.location.assign('./?page=booking');</script>";