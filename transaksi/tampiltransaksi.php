<?php
require_once "../koneksi.php";
$sql = "SELECT p.id_pinjam, a.nama_anggota, b.judul, pt.nama_petugas, p.tgl_pinjam, p.tgl_kembali, p.jumlah
        FROM public.peminjaman p
        JOIN public.anggota a ON p.id_anggota = a.id_anggota
        JOIN public.buku b ON p.id_buku = b.id_buku
        JOIN public.petugas pt ON p.id_petugas = pt.id_petugas
        ORDER BY p.id_pinjam ASC";
$result = pg_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Transaksi Peminjaman</title></head>
<body>
    <h2>Data Transaksi Peminjaman</h2>
    <p><a href="../index.php">Beranda</a> | <a href="formtransaksi.php">+ Tambah Transaksi</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Pinjam</th>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Petugas</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars(trim($row['id_pinjam'])) ?></td>
            <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
            <td><?= htmlspecialchars($row['tgl_pinjam']) ?></td>
            <td><?= htmlspecialchars($row['tgl_kembali']) ?></td>
            <td><?= htmlspecialchars($row['jumlah']) ?></td>
            <td>
                <a href="editransaksi.php?id=<?= urlencode(trim($row['id_pinjam'])) ?>">Edit</a> |
                <a href="hapustransaksi.php?id=<?= urlencode(trim($row['id_pinjam'])) ?>" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
