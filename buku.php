<?php
/**
 * buku.php
 * -----------------------------------------------------------------
 * Soal No. 3 - Pemrograman Web Lanjut (UAS Genap 2025/2026)
 * Script menampilkan form inputan sekaligus menjalankan fungsi
 * Create, Read, Update (+ Delete sebagai tambahan) pada tabel `buku`.
 * -----------------------------------------------------------------
 */
require_once "koneksi.php";

$pesan = "";
$tipePesan = "ok"; // ok | error

// ---------- CREATE ----------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["aksi"]) && $_POST["aksi"] === "simpan") {
    $kd_buku      = trim($_POST["kd_buku"]);
    $judul        = trim($_POST["judul"]);
    $pengarang    = trim($_POST["pengarang"]);
    $penerbit     = trim($_POST["penerbit"]);
    $tahun_terbit = (int)$_POST["tahun_terbit"];
    $stok         = (int)$_POST["stok"];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO buku (kd_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssssii", $kd_buku, $judul, $pengarang, $penerbit, $tahun_terbit, $stok);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Buku \"$judul\" ($kd_buku) berhasil ditambahkan ke katalog.";
    } else {
        $pesan = "Gagal menyimpan: kode buku mungkin sudah dipakai.";
        $tipePesan = "error";
    }
    mysqli_stmt_close($stmt);
}

// ---------- UPDATE ----------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["aksi"]) && $_POST["aksi"] === "update") {
    $kd_buku      = trim($_POST["kd_buku"]);
    $judul        = trim($_POST["judul"]);
    $pengarang    = trim($_POST["pengarang"]);
    $penerbit     = trim($_POST["penerbit"]);
    $tahun_terbit = (int)$_POST["tahun_terbit"];
    $stok         = (int)$_POST["stok"];

    $stmt = mysqli_prepare($koneksi,
        "UPDATE buku SET judul=?, pengarang=?, penerbit=?, tahun_terbit=?, stok=? WHERE kd_buku=?"
    );
    mysqli_stmt_bind_param($stmt, "sssiis", $judul, $pengarang, $penerbit, $tahun_terbit, $stok, $kd_buku);

    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Data buku $kd_buku berhasil diperbarui.";
    } else {
        $pesan = "Gagal memperbarui data buku.";
        $tipePesan = "error";
    }
    mysqli_stmt_close($stmt);
}

// ---------- DELETE (tambahan, di luar bobot soal) ----------
if (isset($_GET["hapus"])) {
    $kd_buku = $_GET["hapus"];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE kd_buku=?");
    mysqli_stmt_bind_param($stmt, "s", $kd_buku);
    if (mysqli_stmt_execute($stmt)) {
        $pesan = "Buku $kd_buku dihapus dari katalog.";
    } else {
        $pesan = "Buku tidak bisa dihapus (mungkin sedang dipinjam).";
        $tipePesan = "error";
    }
    mysqli_stmt_close($stmt);
}

// ---------- Data untuk mode edit ----------
$editData = null;
if (isset($_GET["edit"])) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE kd_buku=?");
    mysqli_stmt_bind_param($stmt, "s", $_GET["edit"]);
    mysqli_stmt_execute($stmt);
    $editData = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

// ---------- READ (daftar semua buku) ----------
$daftarBuku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY kd_buku ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Buku — Perpustakaan UNINDRA</title>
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
            <a href="index.php">Beranda</a>
            <a href="buku.php" class="active">Kelola Buku</a>
            <a href="peminjaman.php">Peminjaman</a>
        </nav>
    </div>

    <p class="eyebrow">Soal No. 3 &middot; Create / Read / Update</p>
    <h2 class="title">Kelola Data Buku</h2>

    <?php if ($pesan): ?>
        <div class="alert alert-<?= $tipePesan ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <div class="two-col">
        <!-- ============ FORM (Create / Update) ============ -->
        <div class="card">
            <div class="card-header">
                <h3><?= $editData ? "Perbarui Buku · " . htmlspecialchars($editData["kd_buku"]) : "Tambah Buku Baru" ?></h3>
                <span class="punch-hole"></span>
            </div>
            <div class="card-body">
                <form method="post" action="buku.php">
                    <input type="hidden" name="aksi" value="<?= $editData ? "update" : "simpan" ?>">

                    <div class="field">
                        <label for="kd_buku">Kode Buku</label>
                        <input type="text" id="kd_buku" name="kd_buku" maxlength="6" required
                               value="<?= htmlspecialchars($editData["kd_buku"] ?? "") ?>"
                               <?= $editData ? "readonly" : "" ?>>
                        <?php if (!$editData): ?><p class="hint">Maksimal 6 karakter, contoh: B0004</p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="judul">Judul Buku</label>
                        <input type="text" id="judul" name="judul" maxlength="100" required
                               value="<?= htmlspecialchars($editData["judul"] ?? "") ?>">
                    </div>

                    <div class="field">
                        <label for="pengarang">Pengarang</label>
                        <input type="text" id="pengarang" name="pengarang" maxlength="50" required
                               value="<?= htmlspecialchars($editData["pengarang"] ?? "") ?>">
                    </div>

                    <div class="field">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" maxlength="50" required
                               value="<?= htmlspecialchars($editData["penerbit"] ?? "") ?>">
                    </div>

                    <div class="field">
                        <label for="tahun_terbit">Tahun Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2100" required
                               value="<?= htmlspecialchars($editData["tahun_terbit"] ?? "") ?>">
                    </div>

                    <div class="field">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" min="0" max="999" required
                               value="<?= htmlspecialchars($editData["stok"] ?? "0") ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <?= $editData ? "Simpan Perubahan" : "Simpan Buku" ?>
                    </button>
                    <?php if ($editData): ?>
                        <a href="buku.php" class="btn btn-ghost">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- ============ TABLE (Read) ============ -->
        <div class="card">
            <div class="card-header">
                <h3>Katalog Buku</h3>
                <span class="punch-hole"></span>
            </div>
            <div class="card-body" style="padding:0;">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($daftarBuku) === 0): ?>
                        <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:24px;">Belum ada data buku.</td></tr>
                    <?php else: while ($row = mysqli_fetch_assoc($daftarBuku)): ?>
                        <tr>
                            <td><span class="code"><?= htmlspecialchars($row["kd_buku"]) ?></span></td>
                            <td>
                                <?= htmlspecialchars($row["judul"]) ?><br>
                                <span style="font-size:12px;color:var(--ink-soft);"><?= htmlspecialchars($row["pengarang"]) ?></span>
                            </td>
                            <td><?= htmlspecialchars($row["tahun_terbit"]) ?></td>
                            <td>
                                <?php if ($row["stok"] <= 0): ?>
                                    <span class="badge badge-empty">Habis</span>
                                <?php elseif ($row["stok"] <= 2): ?>
                                    <span class="badge badge-warn"><?= $row["stok"] ?> tersisa</span>
                                <?php else: ?>
                                    <span class="badge badge-ok"><?= $row["stok"] ?> stok</span>
                                <?php endif; ?>
                            </td>
                            <td class="row-actions">
                                <a class="edit" href="buku.php?edit=<?= urlencode($row["kd_buku"]) ?>">Ubah</a>
                                <a class="hapus" href="buku.php?hapus=<?= urlencode($row["kd_buku"]) ?>"
                                   onclick="return confirm('Hapus buku ini dari katalog?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="foot">
        <span>UAS Pemrograman Web Lanjut · Genap 2025/2026</span>
        <span>Database: uas_1271</span>
    </footer>
</div>
</body>
</html>