<?php

include 'config/app.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Dashboard</title>

   <!-- DataTables -->
  <link rel="stylesheet" href="assets-template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets-template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assets-template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets-template/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="assets-template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="assets-template/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="assets-template/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets-template/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="assets-template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="assets-template/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="assets-template/plugins/summernote/summernote-bs4.min.css">

  <!-- jQuery -->
<script src="assets-template/plugins/jquery/jquery.min.js"></script>

<!-- Custom CSS Preloader Responsive -->
  <style>
    /* Preloader full screen responsive */
    .preloader {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 100vw;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #ffffff;
        z-index: 9999;
    }

    .preloader img {
        width: 60px;   /* lebar tetap */
        height: 60px;
    }

    /* Optional: animasi shake kecil */
    .animation__shake {
        animation: shake 1.5s infinite;
    }

    @keyframes shake {
        0% { transform: translate(1px, 1px) rotate(0deg); }
        10% { transform: translate(-1px, -2px) rotate(-1deg); }
        20% { transform: translate(-3px, 0px) rotate(1deg); }
        30% { transform: translate(3px, 2px) rotate(0deg); }
        40% { transform: translate(1px, -1px) rotate(1deg); }
        50% { transform: translate(-1px, 2px) rotate(-1deg); }
        60% { transform: translate(-3px, 1px) rotate(0deg); }
        70% { transform: translate(3px, 1px) rotate(-1deg); }
        80% { transform: translate(-1px, -1px) rotate(1deg); }
        90% { transform: translate(1px, 2px) rotate(0deg); }
        100% { transform: translate(1px, -2px) rotate(-1deg); }
    }
  </style>

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader">
      <img class="animation__shake" src="assets-template/dist/img/logo5.png" alt="AdminLTELogo">
  </div>


  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index2.php" class="brand-link">
      <img src="assets-template/dist/img/logo5.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Inventory DS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
<div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
    <div class="image mr-2">
        <img src="assets-template/dist/img/user.png" class="img-circle elevation-2" alt="User Image" style="width: 45px; height: 45px; object-fit: cover; background-color: white; padding: 2px; border: 2px solid #e9ecef;">
    </div>
    <div class="info flex-grow-1">
        <a href="#" class="d-block" style="font-size: 0.95rem; font-weight: 500;"><?= htmlspecialchars($_SESSION['nama']); ?></a>
        <small class="text-muted d-block" style="font-size: 0.8rem;">
            <?php 
                $level_text = '';
                if ($_SESSION['level'] == 1) $level_text = 'Administrator';
                elseif ($_SESSION['level'] == 2) $level_text = 'Operator Barang';
                elseif ($_SESSION['level'] == 3) $level_text = 'Operator Mahasiswa';
                echo $level_text;
            ?>
        </small>
    </div>
</div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>
<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->
        <li class="nav-header">Daftar Menu</li>
        <li class="nav-item">
            <a href="index.php" class="nav-link">
                <i class="nav-icon fa fa-home"></i>
                <p>
                    Home
                </p>
            </a>
        </li>

        <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 2) : ?>
        <li class="nav-item">
            <a href="index2.php" class="nav-link">
                <i class="nav-icon fas fa-list"></i>
                <p>
                    Data Barang
                </p>
            </a>
        </li>
        <?php endif; ?>

        <?php if ($_SESSION['level'] == 1 or $_SESSION['level'] == 3) : ?>
        <li class="nav-item">
            <a href="mahasiswa.php" class="nav-link">
                <i class="nav-icon fas fa-user-graduate"></i>
                <p>
                    Data Mahasiswa
                </p>
            </a>
        </li>
        <?php endif; ?>

            <li class="nav-item">
                <a href="pegawai.php" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                    <p>
                        Data Pegawai (Realtime)
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="email.php" class="nav-link">
                    <i class="nav-icon fas fa-envelope"></i>
                    <p>
                        Kirim Email (PHPMailer)
                    </p>
                </a>
            </li>

        <li class="nav-item">
            <a href="crud-modal.php" class="nav-link">
                <i class="nav-icon fas fa-user-cog"></i>
                <p>
                    Data Akun
                </p>
            </a>
        </li>
        <li class="nav-item">
            <a href="logout.php" class="nav-link" onclick="return confirm('Yakin ingin keluar?');">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <p>
                    Keluar
                </p>
            </a>
        </li>
    </ul>
</nav>
<!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>