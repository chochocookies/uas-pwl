<?php
/**
 * koneksi.php
 * -----------------------------------------------------------------
 * Soal No. 1 - Pemrograman Web Lanjut (UAS Genap 2025/2026)
 * Nama   : Eko Aryanto
 * NPM    : 202343501271
 *
 * Ketentuan soal:
 *  - Nama database diawali kata "uas"
 *  - Dilanjutkan 4 digit terakhir NPM -> "1271"
 *  - Nama database  : uas_1271
 * -----------------------------------------------------------------
 * Sesuaikan $host / $user / $pass dengan environment MySQL kamu
 * (default XAMPP/Laragon: user=root, pass=kosong).
 */

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "uas_1271";

function bukaKoneksi(string $host, string $user, string $pass, string $dbname): mysqli
{
    $koneksi = mysqli_connect($host, $user, $pass, $dbname);

    if (!$koneksi) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }

    mysqli_set_charset($koneksi, "utf8mb4");

    return $koneksi;
}

// Variable global $koneksi ini yang dipakai di seluruh halaman (buku.php, peminjaman.php, index.php)
$koneksi = bukaKoneksi($host, $user, $pass, $dbname);