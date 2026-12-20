<?php
require_once "../koneksi.php";
$sql = "SELECT b.id_buku, b.judul, kb.kategori_buku, b.tahun_terbit, b.stok
        FROM public.buku b
        JOIN public.kategoribuku kb ON b.id_kategori = kb.id_kategori
        ORDER BY b.id_buku ASC";
$result = pg_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Buku</title></head>
<body>
    <h2>Data Buku</h2>
    <p><a href="../index.php">Beranda</a> | <a href="formbuku.php">+ Tambah Buku</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Buku</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tahun Terbit</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars(trim($row['id_buku'])) ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['kategori_buku']) ?></td>
            <td><?= htmlspecialchars($row['tahun_terbit']) ?></td>
            <td><?= htmlspecialchars($row['stok']) ?></td>
            <td>
                <a href="editbuku.php?id=<?= urlencode(trim($row['id_buku'])) ?>">Edit</a> |
                <a href="hapusbuku.php?id=<?= urlencode(trim($row['id_buku'])) ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
