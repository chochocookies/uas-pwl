# 📚 Sistem Peminjaman Buku Perpustakaan

**UAS Pemrograman Web Lanjut — Semester Genap 2025/2026**
Fakultas Teknik dan Ilmu Komputer, Universitas Indraprasta PGRI (UNINDRA)

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MySQLi-4479A1?logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/status-selesai-2F5D50)

| | |
|---|---|
| **Nama** | Eko Aryanto |
| **NPM** | 202343501271 |
| **Program Studi** | Teknik Informatika |
| **Mata Kuliah** | Pemrograman Web Lanjut #) |
| **Hari/Tanggal Ujian** | Kamis, 16 Juli 2026 |
| **Sifat Ujian** | Daring (Sore) |

Tema visual proyek ini disebut **"Kartu Katalog"** — mengambil suasana arsip perpustakaan
klasik (kertas hangat, label diketik mesin ketik, kartu peminjaman) lalu dibaca ulang dengan
komponen web modern: kartu dengan bayangan lembut, badge status stok, dan "stempel" digital
**Tepat Waktu / Terlambat** pada hasil transaksi peminjaman.

---

## Daftar Isi

1. [Struktur Proyek](#struktur-proyek)
2. [Cara Menjalankan](#cara-menjalankan)
3. [Soal No. 1 — Koneksi Database](#soal-no-1--koneksi-database-bobot-15)
4. [Soal No. 2 — Query Pembuatan Tabel](#soal-no-2--query-pembuatan-tabel-bobot-15)
5. [Soal No. 3 — CRUD Data Buku](#soal-no-3--crud-data-buku-bobot-40)
6. [Soal No. 4 — Transaksi Peminjaman](#soal-no-4--transaksi-peminjaman-buku-bobot-30)
7. [Hasil Pengujian](#hasil-pengujian)
8. [Teknologi & Praktik Keamanan](#teknologi--praktik-keamanan)

---

## Struktur Proyek

```
uas-pwl-eko/
├── koneksi.php            # Soal No. 1 — konfigurasi & fungsi koneksi database
├── sql/
│   └── schema.sql          # Soal No. 2 — query CREATE TABLE + data contoh
├── buku.php                # Soal No. 3 — CRUD (Create, Read, Update) data buku
├── peminjaman.php          # Soal No. 4 — transaksi peminjaman buku
├── index.php               # Dashboard navigasi antar halaman
├── assets/
│   └── style.css            # Design system bersama seluruh halaman
├── .gitignore
└── README.md
```

> Nama file di atas hanya saran — kalau kamu memakai nama lain, cukup sesuaikan path
> gambar pada bagian dokumentasi di bawah.

## Cara Menjalankan

1. **Siapkan server lokal** — XAMPP, Laragon, atau sejenisnya (Apache + MySQL/MariaDB aktif).
2. **Import database** dari `sql/schema.sql`:
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
   atau lewat **phpMyAdmin**: klik *Import*, pilih file `sql/schema.sql`, jalankan.
   Query ini otomatis membuat database `uas_1271` beserta 3 tabel dan beberapa data contoh.
3. **Sesuaikan kredensial** di `koneksi.php` bila perlu (default: user `root`, tanpa password —
   pengaturan bawaan XAMPP/Laragon).
4. **Jalankan proyek**:
   - *XAMPP*: salin folder ini ke `htdocs/`, lalu buka `http://localhost/uas-pwl-eko/index.php`
   - *PHP built-in server*:
     ```bash
     php -S localhost:8000
     ```
     lalu buka `http://localhost:8000/index.php`
5. Jelajahi 3 halaman: **Beranda** (`index.php`), **Kelola Buku** (`buku.php`),
   **Peminjaman** (`peminjaman.php`) — semuanya saling terhubung lewat menu navigasi di atas.

---

## Soal No. 1 — Koneksi Database (Bobot 15)

**Ketentuan soal:** buat file `koneksi.php` untuk menyimpan setting koneksi database,
dengan nama database diawali kata `uas` lalu dilanjutkan 4 digit terakhir NPM.

**Perhitungan nama database:**

```
NPM   : 202343501271
4 digit terakhir : 1271
Nama database    : uas_1271
```

**Implementasi** (`koneksi.php`) — variabel koneksi dibungkus dalam fungsi `bukaKoneksi()`
supaya rapi dan mudah dipakai ulang di halaman lain, sambil tetap menyediakan variabel
global `$koneksi` yang langsung bisa dipanggil (`require_once "koneksi.php";`):

```php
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

$koneksi = bukaKoneksi($host, $user, $pass, $dbname);
```


---

## Soal No. 2 — Query Pembuatan Tabel (Bobot 15)

**Ketentuan soal:** buat query SQL untuk 3 tabel — `anggota`, `buku`, `peminjaman` — sesuai
skema kolom pada soal.

**File:** `sql/schema.sql`

| Tabel | Kolom Kunci | Keterangan |
|---|---|---|
| `anggota` | `id_anggota` (PK, varchar 6) | nama, alamat, telepon |
| `buku` | `kd_buku` (PK, varchar 6) | judul, pengarang, penerbit, tahun_terbit, **stok** |
| `peminjaman` | `no_pinjam` (PK, varchar 8) | FK ke `id_anggota` & `kd_buku`, tgl_pinjam, tgl_kembali, lama_pinjam, denda |

Relasi `peminjaman.id_anggota → anggota.id_anggota` dan `peminjaman.kd_buku → buku.kd_buku`
dibuat sebagai `FOREIGN KEY` agar integritas data terjaga (tidak bisa mencatat peminjaman
dengan kode anggota/buku yang tidak ada).

```sql
CREATE TABLE IF NOT EXISTS peminjaman (
    no_pinjam    VARCHAR(8)  NOT NULL PRIMARY KEY,
    id_anggota   VARCHAR(6)  NOT NULL,
    kd_buku      VARCHAR(6)  NOT NULL,
    tgl_pinjam   DATE        NOT NULL,
    tgl_kembali  DATE        NOT NULL,
    lama_pinjam  INT(11)     NOT NULL,
    denda        INT(11)     NOT NULL DEFAULT 0,
    CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
    CONSTRAINT fk_peminjaman_buku    FOREIGN KEY (kd_buku)    REFERENCES buku(kd_buku)
);
```

Script juga menyertakan beberapa baris `INSERT` data contoh (3 anggota, 3 buku) supaya
soal No. 3 & No. 4 bisa langsung diuji tanpa perlu input manual dari nol.


---

## Soal No. 3 — CRUD Data Buku (Bobot 40)

**Ketentuan soal:** script PHP yang menampilkan form inputan sekaligus menjalankan fungsi
**Create, Read, Update** data ke tabel `buku`, lengkap dengan tampilan form dan tabelnya.

**File:** `buku.php` — satu halaman yang menangani semuanya:

- **Create** — form di kolom kiri, submit dengan `aksi=simpan` → `INSERT` prepared statement.
- **Read** — tabel katalog di kolom kanan, `SELECT * FROM buku ORDER BY kd_buku`, dengan badge
  warna berbeda tergantung sisa stok (habis / menipis / aman).
- **Update** — klik tautan **"Ubah"** pada baris tabel → form otomatis terisi data buku
  tersebut (`kd_buku` dikunci, field lain bisa diedit) → submit dengan `aksi=update` →
  `UPDATE` prepared statement.
- **Delete** *(nilai tambah, di luar bobot soal)* — tautan **"Hapus"** dengan konfirmasi
  `confirm()` sebelum menghapus baris.

Potongan logika Update:

```php
$stmt = mysqli_prepare($koneksi,
    "UPDATE buku SET judul=?, pengarang=?, penerbit=?, tahun_terbit=?, stok=? WHERE kd_buku=?"
);
mysqli_stmt_bind_param($stmt, "sssiis", $judul, $pengarang, $penerbit, $tahun_terbit, $stok, $kd_buku);
mysqli_stmt_execute($stmt);
```


---

## Soal No. 4 — Transaksi Peminjaman Buku (Bobot 30)

**Ketentuan soal:** aplikasi transaksi peminjaman buku berbasis PHP + MySQLi dengan:

- Form berisi **No. Peminjaman, Nama Anggota, Judul Buku, Tanggal Pinjam, Tanggal Kembali**
- Dropdown **Anggota** & **Buku** diambil langsung dari tabel `anggota` dan `buku`
- **Lama peminjaman** dihitung otomatis dari selisih tanggal
- **Denda**: maksimal peminjaman 7 hari, lebih dari itu kena **Rp5.000/hari** keterlambatan
- **Validasi stok**: jika stok buku habis/tidak cukup → pesan **"Buku tidak tersedia"**,
  transaksi dibatalkan
- Transaksi berhasil → **stok berkurang otomatis** & tersimpan ke tabel `peminjaman`

**File:** `peminjaman.php`

### Alur logika inti

```php
$lamaPinjam = (int)round((strtotime($tgl_kembali) - strtotime($tgl_pinjam)) / 86400);

if (!$buku || (int)$buku["stok"] <= 0) {
    // stok habis -> transaksi dibatalkan
    $errorMsg = "Buku tidak tersedia";
} else {
    $denda = $lamaPinjam > 7 ? ($lamaPinjam - 7) * 5000 : 0;
    // ... INSERT ke peminjaman lalu UPDATE buku SET stok = stok - 1
    // dibungkus mysqli_begin_transaction() supaya konsisten
}
```

Dropdown buku otomatis menandai opsi `disabled` untuk buku dengan stok 0, sehingga user
tidak bisa memilih buku yang memang sudah habis dari awal — validasi tetap dilakukan lagi
di sisi server sebagai lapisan keamanan kedua.

Hasil transaksi ditampilkan di panel kanan dengan "stempel" visual:
- 🟢 **Tepat Waktu** — jika denda Rp 0
- 🔴 **Terlambat** — jika ada denda

Riwayat 10 transaksi terakhir juga ditampilkan di bawah form sebagai referensi cepat.


---

## Hasil Pengujian

Sebelum diserahkan, seluruh alur sudah diuji langsung di server PHP + MySQL (bukan hanya
ditulis di atas kertas). Berikut ringkasan skenario yang sudah diverifikasi berhasil:

| No. | Skenario | Input | Hasil | Status |
|---|---|---|---|---|
| 1 | Buat buku baru | `kd_buku=B0004, stok=2` | Tersimpan, muncul di katalog | ✅ |
| 2 | Ubah data buku | Ubah stok `B0004` jadi `1` | Data ter-update di tabel | ✅ |
| 3 | Peminjaman tepat waktu | Pinjam 5 hari | `Lama: 5 Hari`, `Denda: Rp 0`, stempel **Tepat Waktu** | ✅ |
| 4 | Peminjaman terlambat (contoh soal) | Pinjam 19/06/2026 → kembali 30/06/2026 | `Lama: 11 Hari`, `Denda: Rp 20.000` — **identik dengan contoh output di soal** | ✅ |
| 5 | Stok berkurang otomatis | Setelah transaksi No. 3 & 4 | Stok buku terkait berkurang 1 di database | ✅ |
| 6 | Validasi stok habis | Pinjam buku dengan `stok=0` | Pesan **"Buku tidak tersedia"**, tidak ada baris baru di `peminjaman`, stok tidak minus | ✅ |

---

## Teknologi & Praktik Keamanan

- **PHP 8** native (tanpa framework) + **MySQLi**
- **Prepared statements** (`mysqli_prepare` / `mysqli_stmt_bind_param`) di seluruh query
  INSERT/UPDATE/DELETE untuk mencegah SQL Injection
- **Transaction** (`mysqli_begin_transaction` / `mysqli_commit` / `mysqli_rollback`) pada
  proses simpan peminjaman, supaya insert data transaksi dan pengurangan stok selalu
  konsisten (kalau satu gagal, semua dibatalkan)
- `htmlspecialchars()` pada seluruh output ke HTML untuk mencegah XSS
- HTML5 & CSS3 murni tanpa library eksternal (hanya Google Fonts untuk tipografi)

---

<div align="center">

*Dibuat untuk memenuhi UAS Pemrograman Web Lanjut — Genap 2025/2026 — UNINDRA*

</div>