<?php
require_once "koneksi.php";

$totalAnggota   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM anggota"))['n'];
$totalBuku      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(stok),0) AS n FROM buku"))['n'];
$totalPinjaman  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM peminjaman"))['n'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Perpustakaan UNINDRA — Beranda</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="page-wrap">

    <div class="topbar">
        <div class="brand">
            <span class="mark">UAS · PWL</span>
            <div>
                <h1>Perpustakaan UNINDRA</h1>
                <span class="sub">Sistem Peminjaman Buku &middot; Eko Aryanto / 202343501271</span>
            </div>
        </div>
        <nav class="tabs">
            <a href="index.php" class="active">Beranda</a>
            <a href="buku.php">Kelola Buku</a>
            <a href="peminjaman.php">Peminjaman</a>
        </nav>
    </div>

    <p class="eyebrow">Ikhtisar Katalog</p>
    <h2 class="title">Selamat datang kembali</h2>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="num"><?= (int)$totalAnggota ?></span>
            <span class="label">Anggota terdaftar</span>
        </div>
        <div class="stat-card">
            <span class="num"><?= (int)$totalBuku ?></span>
            <span class="label">Eksemplar buku tersedia (total stok)</span>
        </div>
        <div class="stat-card">
            <span class="num"><?= (int)$totalPinjaman ?></span>
            <span class="label">Transaksi peminjaman tercatat</span>
        </div>
    </div>

    <div class="nav-grid">
        <a class="nav-card" href="buku.php">
            <span class="tag">Soal No. 3</span>
            <h3>Kelola Data Buku</h3>
            <p>Tambah, lihat, dan perbarui data koleksi buku perpustakaan — lengkap dengan tabel katalog.</p>
        </a>
        <a class="nav-card" href="peminjaman.php">
            <span class="tag">Soal No. 4</span>
            <h3>Transaksi Peminjaman</h3>
            <p>Catat peminjaman buku oleh anggota, hitung denda keterlambatan otomatis, dan potong stok.</p>
        </a>
    </div>

    <footer class="foot">
        <span>UAS Pemrograman Web Lanjut · Genap 2025/2026</span>
        <span>Database: uas_1271</span>
    </footer>
</div>
</body>
</html>