<?php
require_once "../koneksi.php";
$sql = "
WITH rekap_denda_anggota AS (
    SELECT
        id_anggota,
        COUNT(*) AS frekuensi_denda,
        SUM(nominal) AS total_denda
    FROM public.denda
    GROUP BY id_anggota
)
SELECT
    a.id_anggota,
    a.nama_anggota,
    pt.nama_petugas,
    kb.kategori_buku,
    b.judul AS judul_buku,
    p.tgl_pinjam,
    p.tgl_kembali,
    p.jumlah,
    COALESCE(rd.frekuensi_denda, 0) AS frekuensi_denda,
    COALESCE(rd.total_denda, 0) AS total_denda,
    SUM(p.jumlah) OVER (PARTITION BY a.id_anggota) AS total_buku_dipinjam_anggota,
    DENSE_RANK() OVER (ORDER BY COALESCE(rd.total_denda, 0) DESC) AS peringkat_denda
FROM public.peminjaman p
JOIN public.anggota a ON p.id_anggota = a.id_anggota
JOIN public.buku b ON p.id_buku = b.id_buku
JOIN public.kategoribuku kb ON b.id_kategori = kb.id_kategori
JOIN public.petugas pt ON p.id_petugas = pt.id_petugas
LEFT JOIN rekap_denda_anggota rd ON a.id_anggota = rd.id_anggota
ORDER BY peringkat_denda ASC, a.id_anggota ASC, p.id_pinjam ASC";

$result = pg_query($conn, $sql);
if (!$result) {
    die("Query laporan gagal: " . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Rekap</title></head>
<body>
    <h2>Laporan Rekap Peminjaman &amp; Denda </h2>
    <p><a href="../index.php">Beranda</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Rank Denda</th>
            <th>ID Anggota</th>
            <th>Nama Anggota</th>
            <th>Petugas</th>
            <th>Kategori</th>
            <th>Judul Buku</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Jumlah</th>
            <th>Total Buku Anggota</th>
            <th>Frekuensi Denda</th>
            <th>Total Denda</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['peringkat_denda']) ?></td>
            <td><?= htmlspecialchars(trim($row['id_anggota'])) ?></td>
            <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
            <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
            <td><?= htmlspecialchars($row['kategori_buku']) ?></td>
            <td><?= htmlspecialchars($row['judul_buku']) ?></td>
            <td><?= htmlspecialchars($row['tgl_pinjam']) ?></td>
            <td><?= htmlspecialchars($row['tgl_kembali']) ?></td>
            <td><?= htmlspecialchars($row['jumlah']) ?></td>
            <td><?= htmlspecialchars($row['total_buku_dipinjam_anggota']) ?></td>
            <td><?= htmlspecialchars($row['frekuensi_denda']) ?></td>
            <td>Rp <?= number_format((int)$row['total_denda'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
