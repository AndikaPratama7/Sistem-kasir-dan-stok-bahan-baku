<?php
// Dipakai semua halaman: cek login + navbar + menu garis tiga
include 'cek_login.php';
$judul = isset($judul) ? $judul : 'Kasir';
$warna = isset($warna) ? $warna : 'dark';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?> - Kasir Teh & Susu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-<?php echo $warna; ?> mb-4 shadow">
    <div class="container-fluid px-4">
        <button class="btn btn-outline-light me-3" data-bs-toggle="offcanvas" data-bs-target="#menuSamping" aria-label="Buka menu">&#9776;</button>
        <span class="navbar-brand me-auto"><?php echo $judul; ?></span>
        <span class="navbar-text me-3 text-white">Halo, <b><?php echo $_SESSION['nama_admin']; ?></b></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>
<div class="offcanvas offcanvas-start" tabindex="-1" id="menuSamping">
    <div class="offcanvas-header"><h5 class="offcanvas-title">Menu</h5><button class="btn-close" data-bs-dismiss="offcanvas"></button></div>
    <div class="offcanvas-body list-group list-group-flush">
        <a href="kasir.php" class="list-group-item list-group-item-action">Kasir</a>
        <a href="penjualan.php" class="list-group-item list-group-item-action">Penjualan</a>
        <a href="bahan_baku.php" class="list-group-item list-group-item-action">Bahan baku</a>
        <a href="closing.php" class="list-group-item list-group-item-danger fw-bold">Closing</a>
    </div>
</div>
