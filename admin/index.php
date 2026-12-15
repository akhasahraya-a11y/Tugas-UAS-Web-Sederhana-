<?php
session_start();
error_reporting(0);
date_default_timezone_set("Asia/Jakarta");
if(!isset($_SESSION['admin'])){
  header("location: ../");
}

$page = $_GET['page'];

require_once '../config.php';

$db = new Database();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Barbershop</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <!-- Header -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="../assets/img/user2-160x160.jpg"
                                 class="user-image rounded-circle shadow"
                                 alt="Foto Profil">

                            <span class="d-none d-md-inline">
                                <?= htmlspecialchars($_SESSION['nama']); ?>
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                            <li class="user-header text-bg-primary">
                                <img src="../assets/img/user2-160x160.jpg"
                                     class="rounded-circle shadow"
                                     alt="Foto Profil">

                                <p>
                                    <?= htmlspecialchars($_SESSION['nama']); ?>
                                    <small>Administrator Barbershop</small>
                                </p>
                            </li>

                            <li class="user-footer">
                                <a href="../logout.php" class="btn btn-default btn-flat float-end">
                                    Logout
                                </a>
                            </li>

                        </ul>
                    </li>
                </ul>

            </div>
        </nav>

        <!-- Sidebar -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="../assets/img/AdminLTELogo.png"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">BARBERSHOP</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">

                    <ul class="nav sidebar-menu flex-column"
                        data-lte-toggle="treeview"
                        role="navigation"
                        data-accordion="false">

                        <li class="nav-item">
                            <a href="./" class="nav-link <?= $page == '' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="./?page=barber" class="nav-link <?= in_array($page, ['barber','tambah-barber','jadwal-barber']) ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-scissors"></i>
                                <p>Data Barber</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="./?page=layanan" class="nav-link <?= in_array($page, ['layanan','tambah-layanan'])? 'active' : '' ?>">
                                <i class="nav-icon bi bi-card-list"></i>
                                <p>Data Layanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="./?page=booking" class="nav-link <?= $page == 'booking' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-calendar-check"></i>
                                <p>Data Booking</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="./?page=antrian" class="nav-link <?= $page == 'antrian' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Data Antrian</p>
                            </a>
                        </li>

                    </ul>

                </nav>
            </div>
        </aside>

        <!-- Konten Utama -->
<main class="app-main">

    <?php
    require_once 'route.php';
    ?>

</main>

        <!-- Footer -->
        <footer class="app-footer">
            <strong>Copyright &copy; 2026 Barbershop.</strong>
            All rights reserved.
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/adminlte.js"></script>

</body>
</html>
