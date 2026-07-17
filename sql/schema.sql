-- =====================================================================
-- Soal No. 2 - Pemrograman Web Lanjut (UAS Genap 2025/2026)
-- Nama  : Eko Aryanto
-- NPM   : 202343501271
-- Database: uas_1271  (uas + 4 digit akhir NPM)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS uas_1271;
USE uas_1271;

-- ---------------------------------------------------------------------
-- Tabel: anggota
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS anggota (
    id_anggota  VARCHAR(6)   NOT NULL PRIMARY KEY,
    nama        VARCHAR(50)  NOT NULL,
    alamat      VARCHAR(100) NOT NULL,
    telepon     VARCHAR(15)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: buku
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS buku (
    kd_buku      VARCHAR(6)   NOT NULL PRIMARY KEY,
    judul        VARCHAR(100) NOT NULL,
    pengarang    VARCHAR(50)  NOT NULL,
    penerbit     VARCHAR(50)  NOT NULL,
    tahun_terbit INT(4)       NOT NULL,
    stok         INT(3)       NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: peminjaman
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS peminjaman (
    no_pinjam    VARCHAR(8)  NOT NULL PRIMARY KEY,
    id_anggota   VARCHAR(6)  NOT NULL,
    kd_buku      VARCHAR(6)  NOT NULL,
    tgl_pinjam   DATE        NOT NULL,
    tgl_kembali  DATE        NOT NULL,
    lama_pinjam  INT(11)     NOT NULL,
    denda        INT(11)     NOT NULL DEFAULT 0,
    CONSTRAINT fk_peminjaman_anggota
        FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_peminjaman_buku
        FOREIGN KEY (kd_buku) REFERENCES buku(kd_buku)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Data contoh (opsional, untuk memudahkan testing soal no. 3 & 4)
-- ---------------------------------------------------------------------
INSERT INTO anggota (id_anggota, nama, alamat, telepon) VALUES
('A0001', 'Susi Handayani', 'Jl. Melati No. 12, Jakarta',  '081234567890'),
('A0002', 'Budi Santoso',   'Jl. Kenanga No. 5, Jakarta',  '081298765432'),
('A0003', 'Rina Wijaya',    'Jl. Anggrek No. 8, Depok',    '081211112222')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO buku (kd_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES
('B0001', 'Pemrograman PHP untuk Pemula',  'Andi Nugroho',    'Elex Media',     2021, 10),
('B0002', 'Belajar MySQLi Dasar',          'Siti Aminah',     'Informatika',    2020, 5),
('B0003', 'Algoritma & Struktur Data',     'Dedi Kurniawan',  'Andi Publisher', 2019, 7)
ON DUPLICATE KEY UPDATE judul = VALUES(judul);