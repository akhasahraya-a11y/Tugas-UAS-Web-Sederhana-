<?php
$bookingMenunggu = $db->countWhere('booking',['status_booking'=>'Menunggu Konfirmasi']);
$bookingHariIni  = $db->countWhere('booking',['tanggal_booking'=>date('Y-m-d')]);
$antreanAktif    = count($db->sql("select * from antrean where tanggal_antrean=CURDATE() and status_antrean in ('Menunggu','Dilayani')"));
$barberAktif     = $db->countWhere('barber',['status'=>'aktif']);
?>

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Dashboard</h3>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="row">

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
          <div class="inner">
            <h3><?= $bookingMenunggu; ?></h3>
            <p>Menunggu Konfirmasi</p>
          </div>
          <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2.5"></circle>
            <path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
          <a href="./?page=booking" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat booking <i class="bi bi-link-45deg"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
          <div class="inner">
            <h3><?= $bookingHariIni; ?></h3>
            <p>Booking Hari Ini</p>
          </div>
          <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
            <rect x="7" y="2" width="2" height="5" rx="1"></rect>
            <rect x="15" y="2" width="2" height="5" rx="1"></rect>
          </svg>
          <a href="./?page=booking" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat booking <i class="bi bi-link-45deg"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3><?= $antreanAktif; ?></h3>
            <p>Antrian Aktif</p>
          </div>
          <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="9" cy="8" r="4"></circle>
            <path d="M1 21a8 8 0 0 1 16 0z"></path>
            <circle cx="17" cy="9" r="3"></circle>
            <path d="M14 21a6 6 0 0 1 9 0z"></path>
          </svg>
          <a href="./?page=antrian" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat antrian <i class="bi bi-link-45deg"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-secondary">
          <div class="inner">
            <h3><?= $barberAktif; ?></h3>
            <p>Barber Aktif</p>
          </div>
          <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="6" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="2"></circle>
            <circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="2"></circle>
            <path d="M8.5 15.5 19 3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
            <path d="M15.5 15.5 5 3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
          </svg>
          <a href="./?page=barber" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat barber <i class="bi bi-link-45deg"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</div>