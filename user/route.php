<?php
$p = $_GET['page'];

switch ($p) {
    case 'booking':
        require_once 'booking.php';
        break;
      
        case 'tambah-booking':
        require_once 'tambah_booking.php';
        break;       

    case 'antrian':
        require_once 'antrian.php';
        break;

    case 'jadwal-barber':
        require_once 'jadwal_barber.php';
        break;   

    default:
        require_once 'dashboard.php';
        break;
}
?>
