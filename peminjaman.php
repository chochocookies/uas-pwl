<?php
/**
 * peminjaman.php
 * -----------------------------------------------------------------
 * Soal No. 4 - Pemrograman Web Lanjut (UAS Genap 2025/2026)
 * Aplikasi transaksi Peminjaman Buku Perpustakaan (PHP + MySQLi)
 *
 * Aturan:
 *  - Dropdown Anggota diambil dari tabel anggota
 *  - Dropdown Buku diambil dari tabel buku
 *  - Lama peminjaman = selisih tgl_kembali - tgl_pinjam
 *  - Maksimal peminjaman 7 hari, lewat itu denda Rp5.000 / hari
 *  - Jika stok buku habis -> pesan "Buku tidak tersedia", transaksi batal
 *  - Transaksi sukses -> stok buku dikurangi 1 & disimpan ke tabel peminjaman
 * -----------------------------------------------------------------
 */
require_once "koneksi.php";

const BATAS_HARI = 7;
const DENDA_PER_HARI = 5000;

$hasil = null;      // isi array hasil transaksi kalau sukses
$errorMsg = null;   // pesan error (mis. "Buku tidak tersedia")

// ---------- Nomor peminjaman otomatis (boleh diedit manual) ----------
$maxRow = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT MAX(CAST(no_pinjam AS UNSIGNED)) AS m FROM peminjaman"));
$nomorSaran = str_pad((int)($maxRow["m"] ?? 0) + 1, 3, "0", STR_PAD_LEFT);

// ---------- Proses transaksi ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $no_pinjam   = trim($_POST["no_pinjam"]);
    $id_anggota  = $_POST["id_anggota"];
    $kd_buku     = $_POST["kd_buku"];
    $tgl_pinjam  = $_POST["tgl_pinjam"];
    $tgl_kembali = $_POST["tgl_kembali"];

    // ambil data buku terkini (untuk cek stok & tampilkan judul)
    $stmtBuku = mysqli_prepare($koneksi, "SELECT judul, stok FROM buku WHERE kd_buku=?");
    mysqli_stmt_bind_param($stmtBuku, "s", $kd_buku);
    mysqli_stmt_execute($stmtBuku);
    $buku = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBuku));
    mysqli_stmt_close($stmtBuku);

    $stmtAnggota = mysqli_prepare($koneksi, "SELECT nama FROM anggota WHERE id_anggota=?");
    mysqli_stmt_bind_param($stmtAnggota, "s", $id_anggota);
    mysqli_stmt_execute($stmtAnggota);
    $anggota = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtAnggota));
    mysqli_stmt_close($stmtAnggota);

    $tglPinjamTs  = strtotime($tgl_pinjam);
    $tglKembaliTs = strtotime($tgl_kembali);
    $lamaPinjam   = (int)round(($tglKembaliTs - $tglPinjamTs) / 86400);

    if ($lamaPinjam < 0) {
        $errorMsg = "Tanggal kembali tidak boleh sebelum tanggal pinjam.";
    } elseif (!$buku || (int)$buku["stok"] <= 0) {
        // ----------- Ketentuan: stok habis -> transaksi batal -----------
        $errorMsg = "Buku tidak tersedia";
    } else {
        $denda = $lamaPinjam > BATAS_HARI ? ($lamaPinjam - BATAS_HARI) * DENDA_PER_HARI : 0;

        mysqli_begin_transaction($koneksi);
        try {
            $stmtInsert = mysqli_prepare($koneksi,
                "INSERT INTO peminjaman (no_pinjam, id_anggota, kd_buku, tgl_pinjam, tgl_kembali, lama_pinjam, denda)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmtInsert, "sssssii",
                $no_pinjam, $id_anggota, $kd_buku, $tgl_pinjam, $tgl_kembali, $lamaPinjam, $denda
            );
            mysqli_stmt_execute($stmtInsert);
            mysqli_stmt_close($stmtInsert);

            // kurangi stok buku (hanya jika masih tersedia, dicek ulang di query)
            $stmtStok = mysqli_prepare($koneksi, "UPDATE buku SET stok = stok - 1 WHERE kd_buku=? AND stok > 0");
            mysqli_stmt_bind_param($stmtStok, "s", $kd_buku);
            mysqli_stmt_execute($stmtStok);
            if (mysqli_stmt_affected_rows($stmtStok) === 0) {
                throw new Exception("Buku tidak tersedia");
            }
            mysqli_stmt_close($stmtStok);

            mysqli_commit($koneksi);

            $hasil = [
                "no_pinjam"   => $no_pinjam,
                "nama"        => $anggota["nama"] ?? $id_anggota,
                "judul"       => $buku["judul"] ?? $kd_buku,
                "tgl_pinjam"  => $tgl_pinjam,
                "tgl_kembali" => $tgl_kembali,
                "lama"        => $lamaPinjam,
                "denda"       => $denda,
            ];
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $errorMsg = "Buku tidak tersedia";
        }
    }

    // refresh nomor saran setelah submit
    $maxRow = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT MAX(CAST(no_pinjam AS UNSIGNED)) AS m FROM peminjaman"));
    $nomorSaran = str_pad((int)($maxRow["m"] ?? 0) + 1, 3, "0", STR_PAD_LEFT);
}

// ---------- Data dropdown ----------
$listAnggota = mysqli_query($koneksi, "SELECT id_anggota, nama FROM anggota ORDER BY nama ASC");
$listBuku    = mysqli_query($koneksi, "SELECT kd_buku, judul, stok FROM buku ORDER BY judul ASC");

// ---------- Riwayat transaksi ----------
$riwayat = mysqli_query($koneksi, "
    SELECT p.no_pinjam, a.nama, b.judul, p.tgl_pinjam, p.tgl_kembali, p.lama_pinjam, p.denda
    FROM peminjaman p
    JOIN anggota a ON a.id_anggota = p.id_anggota
    JOIN buku b ON b.kd_buku = p.kd_buku
    ORDER BY p.no_pinjam DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Peminjaman — Perpustakaan UNINDRA</title>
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
            <a href="buku.php">Kelola Buku</a>
            <a href="peminjaman.php" class="active">Peminjaman</a>
        </nav>
    </div>

    <p class="eyebrow">Soal No. 4 &middot; Transaksi</p>
    <h2 class="title">Transaksi Peminjaman Buku</h2>

    <div class="two-col">
        <!-- ============ INPUT ============ -->
        <div class="card">
            <div class="card-header">
                <h3>Transaksi Peminjaman Buku</h3>
                <span class="punch-hole"></span>
            </div>
            <div class="card-body">
                <?php if ($errorMsg): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($errorMsg) ?></div>
                <?php endif; ?>

                <form method="post" action="peminjaman.php">
                    <div class="field">
                        <label for="no_pinjam">No. Peminjaman</label>
                        <input type="text" id="no_pinjam" name="no_pinjam" maxlength="8" required
                               value="<?= htmlspecialchars($_POST["no_pinjam"] ?? $nomorSaran) ?>">
                    </div>

                    <div class="field">
                        <label for="id_anggota">Nama Anggota</label>
                        <select id="id_anggota" name="id_anggota" required>
                            <option value="">— pilih anggota —</option>
                            <?php mysqli_data_seek($listAnggota, 0); while ($a = mysqli_fetch_assoc($listAnggota)): ?>
                                <option value="<?= htmlspecialchars($a["id_anggota"]) ?>"
                                    <?= (($_POST["id_anggota"] ?? "") === $a["id_anggota"]) ? "selected" : "" ?>>
                                    <?= htmlspecialchars($a["nama"]) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="kd_buku">Judul Buku</label>
                        <select id="kd_buku" name="kd_buku" required>
                            <option value="">— pilih buku —</option>
                            <?php mysqli_data_seek($listBuku, 0); while ($b = mysqli_fetch_assoc($listBuku)): ?>
                                <option value="<?= htmlspecialchars($b["kd_buku"]) ?>"
                                    <?= (($_POST["kd_buku"] ?? "") === $b["kd_buku"]) ? "selected" : "" ?>
                                    <?= $b["stok"] <= 0 ? "disabled" : "" ?>>
                                    <?= htmlspecialchars($b["judul"]) ?> (stok: <?= (int)$b["stok"] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="tgl_pinjam">Tanggal Pinjam</label>
                        <input type="date" id="tgl_pinjam" name="tgl_pinjam" required
                               value="<?= htmlspecialchars($_POST["tgl_pinjam"] ?? date("Y-m-d")) ?>">
                    </div>

                    <div class="field">
                        <label for="tgl_kembali">Tanggal Kembali</label>
                        <input type="date" id="tgl_kembali" name="tgl_kembali" required
                               value="<?= htmlspecialchars($_POST["tgl_kembali"] ?? date("Y-m-d")) ?>">
                        <p class="hint">Maks. <?= BATAS_HARI ?> hari tanpa denda &middot; Rp<?= number_format(DENDA_PER_HARI, 0, ",", ".") ?>/hari keterlambatan</p>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

        <!-- ============ OUTPUT ============ -->
        <div class="card">
            <div class="card-header">
                <h3><?= $hasil ? "Data Berhasil Disimpan" : "Hasil Transaksi" ?></h3>
                <span class="punch-hole"></span>
            </div>
            <div class="card-body">
                <?php if ($hasil): ?>
                    <div class="result-row"><span class="label">No. Peminjaman</span><span class="value"><?= htmlspecialchars($hasil["no_pinjam"]) ?></span></div>
                    <div class="result-row"><span class="label">Anggota</span><span class="value"><?= htmlspecialchars($hasil["nama"]) ?></span></div>
                    <div class="result-row"><span class="label">Buku</span><span class="value"><?= htmlspecialchars($hasil["judul"]) ?></span></div>
                    <div class="result-row"><span class="label">Lama Pinjam</span><span class="value"><?= $hasil["lama"] ?> Hari</span></div>
                    <div class="result-row"><span class="label">Denda</span><span class="value">Rp <?= number_format($hasil["denda"], 0, ",", ".") ?></span></div>

                    <div class="stamp-wrap">
                        <?php if ($hasil["denda"] > 0): ?>
                            <span class="stamp late">Terlambat</span>
                        <?php else: ?>
                            <span class="stamp ontime">Tepat Waktu</span>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="output-empty">
                        <span class="glyph">&#8213;</span>
                        <span>Isi form di sebelah kiri lalu klik <strong>Simpan</strong> untuk melihat hasil perhitungan lama pinjam &amp; denda di sini.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ============ RIWAYAT (nilai tambah, memudahkan pengecekan) ============ -->
    <div class="card" style="margin-top:24px;">
        <div class="card-header">
            <h3>Riwayat Peminjaman Terbaru</h3>
            <span class="punch-hole"></span>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Pinjam</th>
                        <th>Kembali</th>
                        <th>Lama</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($riwayat) === 0): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:24px;">Belum ada transaksi.</td></tr>
                <?php else: while ($r = mysqli_fetch_assoc($riwayat)): ?>
                    <tr>
                        <td><span class="code"><?= htmlspecialchars($r["no_pinjam"]) ?></span></td>
                        <td><?= htmlspecialchars($r["nama"]) ?></td>
                        <td><?= htmlspecialchars($r["judul"]) ?></td>
                        <td><?= htmlspecialchars($r["tgl_pinjam"]) ?></td>
                        <td><?= htmlspecialchars($r["tgl_kembali"]) ?></td>
                        <td><?= (int)$r["lama_pinjam"] ?> hari</td>
                        <td>
                            <?php if ($r["denda"] > 0): ?>
                                <span class="badge badge-warn">Rp <?= number_format($r["denda"], 0, ",", ".") ?></span>
                            <?php else: ?>
                                <span class="badge badge-ok">Rp 0</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="foot">
        <span>UAS Pemrograman Web Lanjut · Genap 2025/2026</span>
        <span>Database: uas_1271</span>
    </footer>
</div>
</body>
</html>