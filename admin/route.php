<?php
$p = $_GET['page'];
// var_dump($p);

switch ($p) {
    case 'barber':
        require_once 'barber.php';
        break; 
        
    case 'tambah-barber':
        require_once 'tambah_barber.php';
        break;  
 
    case 'jadwal-barber':
        require_once 'jadwal_barber.php';
        break;       
        
    case 'layanan':
        require_once 'layanan.php';
        break;

    case 'tambah-layanan':
        require_once 'tambah_layanan.php';
        break;     

    case 'booking':
        require_once 'booking.php';
        break;
        
    case 'status-booking':
        require_once 'status_booking.php';
        break;   

    case 'antrian':
        require_once 'antrian.php';
        break;

    case 'status-antrian':
        require_once 'status_antrian.php';
        break;    


    default:
        require_once 'dashboard.php';
        break;
}
?>
