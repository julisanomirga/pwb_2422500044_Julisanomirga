<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Admin PetShop - Dashboard</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome (Menggunakan CDN agar pasti terbaca) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- CSS Utama AdminLTE 3 (Menggunakan CDN agar layout langsung rapi) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar Atas Bawaan AdminLTE 3 -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Tombol garis tiga untuk buka/tutup sidebar -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?= base_url('admin') ?>" class="nav-link">Home</a>
            </li>
        </ul>

        <!-- Menu Kanan Atas -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->